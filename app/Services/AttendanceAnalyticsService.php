<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\SchoolClass;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class AttendanceAnalyticsService
{
    /**
     * Get real-time AI-assisted smart insights and actionable suggestions for dashboard.
     */
    public function getSmartActionableInsights(?string $date = null): array
    {
        $date = $date ?: now('Asia/Jakarta')->format('Y-m-d');

        $anomalies = $this->getArrivalAnomalies($date);
        $chronicLate = $this->getChronicTardiness(14, 2);
        $peakTraffic = $this->getPeakTrafficAnalysis($date);
        $earlyWarnings = $this->getEarlyWarningStudents();

        $insights = [];

        // 1. Peak Traffic Insight
        if ($peakTraffic['peak_slot']) {
            $insights[] = [
                'type'        => 'traffic',
                'badge'       => 'Analisis Beban Kiosk',
                'severity'    => 'info',
                'title'       => 'Puncak Kedatangan Siswa: ' . $peakTraffic['peak_slot'],
                'description' => "Sebanyak {$peakTraffic['peak_count']} siswa ({$peakTraffic['peak_percentage']}%) tiba pada rentang {$peakTraffic['peak_slot']}. {$peakTraffic['recommendation']}",
                'icon'        => 'chart',
            ];
        }

        // 2. Chronic Tardiness Insight
        if (!empty($chronicLate)) {
            $count = count($chronicLate);
            $names = implode(', ', array_slice(array_column($chronicLate, 'name'), 0, 3));
            if ($count > 3) {
                $names .= ' dan ' . ($count - 3) . ' siswa lainnya';
            }

            $insights[] = [
                'type'        => 'late',
                'badge'       => 'Pola Keterlambatan',
                'severity'    => 'warning',
                'title'       => "{$count} Siswa Memiliki Pola Terlambat Berulang (14 Hari Terakhir)",
                'description' => "Siswa teridentifikasi: {$names}. Disarankan mengirim notifikasi perhatian kepada wali murid dan guru BK.",
                'icon'        => 'clock',
            ];
        }

        // 3. Early Warning Insight
        if (!empty($earlyWarnings)) {
            $count = count($earlyWarnings);
            $insights[] = [
                'type'        => 'risk',
                'badge'       => 'Peringatan Dini (Early Warning)',
                'severity'    => 'danger',
                'title'       => "{$count} Siswa Terdeteksi Berisiko Tinggi Kehadiran Rendah",
                'description' => 'Terdapat siswa dengan akumulasi alpa atau penurunan kehadiran drastis di bawah 75%. Perlu pemanggilan wali murid segera.',
                'icon'        => 'alert',
            ];
        }

        // 4. Positive Reinforcement Insight if everything is good
        if (empty($insights)) {
            $insights[] = [
                'type'        => 'positive',
                'badge'       => 'Kondisi Optimal',
                'severity'    => 'success',
                'title'       => 'Presensi Sekolah Berjalan Kondusif',
                'description' => 'Tidak ditemukan anomali keterlambatan massal maupun penurunan drastis kehadiran hari ini.',
                'icon'        => 'check',
            ];
        }

        return [
            'date'           => $date,
            'insights'       => $insights,
            'anomalies'      => $anomalies,
            'chronic_late'   => $chronicLate,
            'peak_traffic'   => $peakTraffic,
            'early_warnings' => $earlyWarnings,
        ];
    }

    /**
     * Detect arrival time anomalies today compared to each student's baseline arrival time.
     */
    public function getArrivalAnomalies(string $date): array
    {
        // Get attendances for today
        $todayAttendances = Attendance::with('student.schoolClass')
            ->where('date', $date)
            ->whereNotNull('time')
            ->get();

        if ($todayAttendances->isEmpty()) {
            return [];
        }

        $studentIds = $todayAttendances->pluck('student_id')->unique();

        // Get past 30 days historical arrival times for these students
        $history = Attendance::whereIn('student_id', $studentIds)
            ->where('date', '<', $date)
            ->where('date', '>=', Carbon::parse($date)->subDays(30)->format('Y-m-d'))
            ->whereNotNull('time')
            ->select('student_id', 'time')
            ->get()
            ->groupBy('student_id');

        $anomalies = [];

        foreach ($todayAttendances as $att) {
            $stId = $att->student_id;
            $pastRecords = $history->get($stId, collect());

            // Need at least 3 historical records to establish baseline
            if ($pastRecords->count() < 3) {
                continue;
            }

            // Convert time strings to minutes from midnight
            $pastMinutes = $pastRecords->map(fn($r) => $this->timeToMinutes($r->time))->filter();
            $todayMinutes = $this->timeToMinutes($att->time);

            if ($pastMinutes->isEmpty() || !$todayMinutes) {
                continue;
            }

            $mean = $pastMinutes->avg();
            $stdDev = $this->calculateStdDev($pastMinutes->toArray(), $mean);

            $diff = $todayMinutes - $mean;

            // Flag as anomaly if shift > 30 minutes and > 1.5 standard deviation
            if (abs($diff) >= 30 && ($stdDev == 0 || abs($diff) > 1.5 * $stdDev)) {
                $statusType = $diff > 0 ? 'sangat_terlambat_dari_kebiasaan' : 'jauh_lebih_awal';
                $formattedMean = $this->minutesToTime((int) round($mean));

                $anomalies[] = [
                    'student_id'   => $att->student->id,
                    'name'         => $att->student->full_name,
                    'nis'          => $att->student->nis,
                    'class_name'   => $att->student->schoolClass->name ?? '-',
                    'today_time'   => substr($att->time, 0, 5),
                    'usual_time'   => $formattedMean,
                    'shift_min'    => (int) round($diff),
                    'type'         => $statusType,
                    'status'       => $att->status,
                    'description'  => $diff > 0
                        ? "Tiba pukul " . substr($att->time, 0, 5) . " WIB (terlambat " . round($diff) . " menit dari jam biasa {$formattedMean} WIB)"
                        : "Tiba jauh lebih awal pukul " . substr($att->time, 0, 5) . " WIB (biasanya {$formattedMean} WIB)",
                ];
            }
        }

        return $anomalies;
    }

    /**
     * Identify students with chronic tardiness (late >= threshold in the last N days).
     */
    public function getChronicTardiness(int $days = 14, int $threshold = 2): array
    {
        $startDate = now('Asia/Jakarta')->subDays($days)->format('Y-m-d');

        $records = Attendance::with('student.schoolClass')
            ->where('date', '>=', $startDate)
            ->where('status', 'terlambat')
            ->get()
            ->groupBy('student_id');

        $result = [];

        foreach ($records as $stId => $lateAttendances) {
            if ($lateAttendances->count() >= $threshold) {
                $student = $lateAttendances->first()->student;
                if (!$student) {
                    continue;
                }

                // Average arrival time when late
                $avgMinutes = $lateAttendances->map(fn($r) => $this->timeToMinutes($r->time))->filter()->avg();
                $avgTime = $avgMinutes ? $this->minutesToTime((int) round($avgMinutes)) : '-';

                $result[] = [
                    'student_id'   => $student->id,
                    'name'         => $student->full_name,
                    'nis'          => $student->nis,
                    'class_name'   => $student->schoolClass->name ?? '-',
                    'late_count'   => $lateAttendances->count(),
                    'avg_late_time'=> $avgTime,
                    'latest_date'  => $lateAttendances->max('date'),
                ];
            }
        }

        // Sort descending by late count
        usort($result, fn($a, $b) => $b['late_count'] <=> $a['late_count']);

        return $result;
    }

    /**
     * Analyze peak traffic arrival distribution by 10-minute clusters.
     */
    public function getPeakTrafficAnalysis(?string $date = null): array
    {
        $date = $date ?: now('Asia/Jakarta')->format('Y-m-d');

        $attendances = Attendance::where('date', $date)
            ->whereNotNull('time')
            ->select('time')
            ->get();

        if ($attendances->isEmpty()) {
            return [
                'peak_slot'       => null,
                'peak_count'      => 0,
                'peak_percentage' => 0,
                'distribution'    => [],
                'recommendation'  => 'Belum ada data scan presensi untuk dianalisis.',
            ];
        }

        $slots = [
            '06:00 - 06:15' => 0,
            '06:15 - 06:30' => 0,
            '06:30 - 06:45' => 0,
            '06:45 - 07:00' => 0,
            '07:00 - 07:15' => 0,
            '07:15+'        => 0,
        ];

        foreach ($attendances as $att) {
            $time = substr($att->time, 0, 5);
            if ($time < '06:15') {
                $slots['06:00 - 06:15']++;
            } elseif ($time < '06:30') {
                $slots['06:15 - 06:30']++;
            } elseif ($time < '06:45') {
                $slots['06:30 - 06:45']++;
            } elseif ($time < '07:00') {
                $slots['06:45 - 07:00']++;
            } elseif ($time < '07:15') {
                $slots['07:00 - 07:15']++;
            } else {
                $slots['07:15+']++;
            }
        }

        $maxCount = 0;
        $peakSlot = null;
        foreach ($slots as $slot => $count) {
            if ($count > $maxCount) {
                $maxCount = $count;
                $peakSlot = $slot;
            }
        }

        $total = $attendances->count();
        $percentage = $total > 0 ? round(($maxCount / $total) * 100) : 0;

        $rec = 'Beban kiosk seimbang.';
        if ($percentage > 50) {
            $rec = "Lebih dari {$percentage}% kedatangan menumpuk pada slot {$peakSlot}. Pastikan kamera presensi dibuka tepat waktu untuk mencegah antrean.";
        }

        return [
            'peak_slot'       => $peakSlot,
            'peak_count'      => $maxCount,
            'peak_percentage' => $percentage,
            'distribution'    => $slots,
            'recommendation'  => $rec,
        ];
    }

    /**
     * Identify high-risk students (attendance rate < 75% or consecutive alpha >= 2).
     */
    public function getEarlyWarningStudents(int $days = 30): array
    {
        $startDate = now('Asia/Jakarta')->subDays($days)->format('Y-m-d');

        $students = Student::active()->with('schoolClass')->get();
        if ($students->isEmpty()) {
            return [];
        }

        $allAttendances = Attendance::where('date', '>=', $startDate)
            ->get()
            ->groupBy('student_id');

        $warnings = [];

        foreach ($students as $st) {
            $records = $allAttendances->get($st->id, collect());
            $totalDays = $records->count();

            if ($totalDays < 3) {
                continue;
            }

            $hadirCount = $records->whereIn('status', ['hadir', 'terlambat'])->count();
            $alpaCount = $records->where('status', 'alpa')->count();
            $rate = round(($hadirCount / $totalDays) * 100, 1);

            if ($rate < 75 || $alpaCount >= 2) {
                $warnings[] = [
                    'student_id'      => $st->id,
                    'name'            => $st->full_name,
                    'nis'             => $st->nis,
                    'class_name'      => $st->schoolClass->name ?? '-',
                    'attendance_rate' => $rate,
                    'alpa_count'      => $alpaCount,
                    'risk_level'      => $rate < 60 || $alpaCount >= 4 ? 'Tinggi' : 'Sedang',
                ];
            }
        }

        usort($warnings, fn($a, $b) => $a['attendance_rate'] <=> $b['attendance_rate']);

        return $warnings;
    }

    /**
     * Helper to convert HH:MM:SS to minutes.
     */
    protected function timeToMinutes(?string $timeStr): ?int
    {
        if (!$timeStr) {
            return null;
        }
        $parts = explode(':', $timeStr);
        if (count($parts) < 2) {
            return null;
        }
        return ((int) $parts[0]) * 60 + ((int) $parts[1]);
    }

    /**
     * Helper to convert minutes to HH:MM format.
     */
    protected function minutesToTime(int $minutes): string
    {
        $h = floor($minutes / 60);
        $m = $minutes % 60;
        return sprintf('%02d:%02d', $h, $m);
    }

    /**
     * Helper to calculate population standard deviation.
     */
    protected function calculateStdDev(array $numbers, float $mean): float
    {
        $count = count($numbers);
        if ($count <= 1) {
            return 0.0;
        }
        $sumSquares = 0;
        foreach ($numbers as $num) {
            $sumSquares += pow($num - $mean, 2);
        }
        return sqrt($sumSquares / $count);
    }
}
