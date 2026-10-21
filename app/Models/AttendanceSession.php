<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class AttendanceSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'date',
        'academic_year_id',
        'class_id',
        'type',
        'start_time',
        'end_time',
        'late_tolerance_time',
        'is_active',
        'description',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class, 'session_id');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeToday($query)
    {
        return $query->where('date', now()->format('Y-m-d'));
    }

    /**
     * Cek apakah waktu saat ini masuk dalam jendela sesi (start_time s/d end_time).
     */
    public function isOpenAt(?string $currentTime = null): bool
    {
        if (!$this->is_active) {
            return false;
        }

        $sessionDate = $this->date instanceof \Carbon\Carbon ? $this->date->format('Y-m-d') : substr((string)$this->date, 0, 10);
        $today = now('Asia/Jakarta')->format('Y-m-d');
        if ($sessionDate !== $today) {
            return false;
        }

        $time = $currentTime ?? now('Asia/Jakarta')->format('H:i:s');
        $startTime = strlen($this->start_time) === 5 ? $this->start_time . ':00' : $this->start_time;
        $endTime = strlen($this->end_time) === 5 ? $this->end_time . ':00' : $this->end_time;

        return $time >= $startTime && $time <= $endTime;
    }

    /**
     * Cek apakah waktu saat ini terlambat (melebihi late_tolerance_time).
     */
    public function isLateAt(?string $currentTime = null): bool
    {
        $time = $currentTime ?? now('Asia/Jakarta')->format('H:i:s');
        $lateTime = strlen($this->late_tolerance_time) === 5 ? $this->late_tolerance_time . ':00' : $this->late_tolerance_time;

        return $time > $lateTime;
    }

    public function getStatusBadgeAttribute(): string
    {
        if (!$this->is_active) {
            return '<span class="inline-flex items-center rounded-full bg-gray-100 text-gray-700 text-[10px] font-black uppercase tracking-wider px-2.5 py-1">Nonaktif</span>';
        }

        $now = now()->format('H:i:s');
        if ($this->date->format('Y-m-d') === now()->format('Y-m-d') && $this->isOpenAt($now)) {
            return '<span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-black uppercase tracking-wider px-2.5 py-1"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> Buka (Aktif)</span>';
        }

        if ($now > $this->end_time) {
            return '<span class="inline-flex items-center rounded-full bg-red-50 text-red-700 border border-red-200 text-[10px] font-black uppercase tracking-wider px-2.5 py-1">Ditutup</span>';
        }

        return '<span class="inline-flex items-center rounded-full bg-amber-50 text-amber-700 border border-amber-200 text-[10px] font-black uppercase tracking-wider px-2.5 py-1">Belum Dibuka</span>';
    }
}
