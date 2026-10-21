<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'session_id',
        'date',
        'time',
        'status',
        'source',
        'photo_path',
        'notes',
        'attachment_path',
        'ip_address',
        'device_info',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
        ];
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function attendanceSession()
    {
        return $this->belongsTo(AttendanceSession::class, 'session_id');
    }

    public function scopeToday($query)
    {
        return $query->where('date', now()->format('Y-m-d'));
    }

    public function scopeByDate($query, $date)
    {
        return $query->where('date', $date);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'hadir' => 'Hadir',
            'terlambat' => 'Terlambat',
            'izin' => 'Izin',
            'sakit' => 'Sakit',
            'dispensasi' => 'Dispensasi',
            'alpa' => 'Alpa / Tidak Hadir',
            default => ucfirst($this->status),
        };
    }

    public function getSourceLabelAttribute(): string
    {
        return match ($this->source) {
            'FACE_RECOGNITION' => 'Kamera Wajah',
            'MANUAL' => 'Input Manual',
            default => $this->source ?? 'Sistem',
        };
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'hadir' => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
            'terlambat' => 'bg-amber-50 text-amber-700 border border-amber-200',
            'izin' => 'bg-sky-50 text-sky-700 border border-sky-200',
            'sakit' => 'bg-purple-50 text-purple-700 border border-purple-200',
            'dispensasi' => 'bg-amber-50 text-amber-800 border border-amber-300',
            'alpa' => 'bg-rose-50 text-rose-700 border border-rose-200',
            default => 'bg-gray-100 text-gray-700 border border-gray-200',
        };
    }
}
