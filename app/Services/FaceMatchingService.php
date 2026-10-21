<?php

namespace App\Services;

use App\Interfaces\FaceEmbeddingGeneratorInterface;
use App\Models\FaceEmbedding;
use App\Models\FaceProfile;
use App\Models\Student;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

class FaceMatchingService
{
    // Threshold minimal similarity (0.0 - 1.0) untuk kecocokan wajah
    private const SIMILARITY_THRESHOLD = 0.65;

    public function __construct(
        private FaceEmbeddingGeneratorInterface $embeddingGenerator
    ) {}

    /**
     * Mencocokkan input wajah (bisa berupa vektor atau file gambar) dengan seluruh face profile siswa yang berstatus 'approved'.
     *
     * @param string|array $imageOrVector Path gambar sementara ATAU array vektor embedding
     * @param int|null $filterClassId Batasi pencarian pada kelas tertentu jika ada
     * @return array{matched: bool, student: ?Student, confidence: float, message: string}
     */
    public function match($imageOrVector, ?int $filterClassId = null): array
    {
        // 1. Ambil embedding target
        if (is_array($imageOrVector)) {
            $targetVector = $imageOrVector;
        } elseif (is_string($imageOrVector) && file_exists($imageOrVector)) {
            try {
                $gen = $this->embeddingGenerator->generate($imageOrVector);
                $targetVector = $gen['embedding'];
            } catch (\Throwable $e) {
                return [
                    'matched' => false,
                    'student' => null,
                    'confidence' => 0.0,
                    'message' => 'Gagal mengekstrak fitur wajah: ' . $e->getMessage(),
                ];
            }
        } else {
            return [
                'matched' => false,
                'student' => null,
                'confidence' => 0.0,
                'message' => 'Format input wajah tidak valid.',
            ];
        }

        // 2. Query seluruh profile wajah siswa yang disetujui (Approved)
        $query = FaceProfile::approved()->with(['student.schoolClass', 'embeddings']);

        if ($filterClassId) {
            $query->whereHas('student', fn ($q) => $q->where('class_id', $filterClassId));
        }

        $profiles = $query->get();

        if ($profiles->isEmpty()) {
            return [
                'matched' => false,
                'student' => null,
                'confidence' => 0.0,
                'message' => 'Belum ada profil wajah siswa yang disetujui.',
            ];
        }

        $bestMatchStudent = null;
        $highestSimilarity = 0.0;

        foreach ($profiles as $profile) {
            foreach ($profile->embeddings as $embedding) {
                $storedVector = $embedding->embedding_data;
                if (empty($storedVector)) {
                    continue;
                }

                $similarity = $this->embeddingGenerator->compare($targetVector, $storedVector);

                if ($similarity > $highestSimilarity) {
                    $highestSimilarity = $similarity;
                    $bestMatchStudent = $profile->student;
                }
            }
        }

        $isMatched = $highestSimilarity >= self::SIMILARITY_THRESHOLD && $bestMatchStudent !== null;

        return [
            'matched' => $isMatched,
            'student' => $isMatched ? $bestMatchStudent : null,
            'confidence' => round($highestSimilarity, 4),
            'message' => $isMatched 
                ? 'Wajah berhasil dikenali sebagai ' . $bestMatchStudent->full_name
                : 'Wajah tidak cocok dengan profil siswa terdaftar (kemiripan: ' . round($highestSimilarity * 100) . '%).',
        ];
    }

    /**
     * Mengambil daftar data referensi siswa yang memiliki face profile aktif
     * untuk digunakan oleh kamera kiosk frontend.
     */
    public function getActiveFaceProfilesForKiosk(?int $classId = null): Collection
    {
        $query = Student::active()
            ->whereHas('faceProfile', fn ($q) => $q->where('status', 'approved'))
            ->with(['schoolClass', 'faceProfile.primaryEmbedding']);

        if ($classId) {
            $query->where('class_id', $classId);
        }

        return $query->get()->map(function ($student) {
            $primary = $student->faceProfile?->primaryEmbedding;
            return [
                'id' => $student->id,
                'name' => $student->full_name,
                'nis' => $student->nis,
                'class' => $student->schoolClass?->name ?? '-',
                'photo_url' => $primary ? route('admin.face-profiles.image', $primary->id) : null,
                'sample_count' => $student->faceProfile?->sample_count ?? 0,
            ];
        });
    }
}
