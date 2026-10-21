<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class AttendanceRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'parent_profile_id',
        'type',
        'start_date',
        'end_date',
        'reason',
        'attachment_path',
        'status',
        'approved_by',
        'approved_at',
        'rejection_reason',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'approved_at' => 'datetime',
        ];
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function parentProfile()
    {
        return $this->belongsTo(ParentProfile::class);
    }

    public function approvedByUser()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    public function getTypeBadgeClassAttribute(): string
    {
        return match ($this->type) {
            'izin' => 'bg-sky-50 text-sky-700 border border-sky-200',
            'sakit' => 'bg-purple-50 text-purple-700 border border-purple-200',
            'dispensasi' => 'bg-amber-50 text-amber-700 border border-amber-200',
            default => 'bg-gray-100 text-gray-700 border border-gray-200',
        };
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'bg-amber-50 text-amber-700 border border-amber-200',
            'approved' => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
            'rejected' => 'bg-rose-50 text-rose-700 border border-rose-200',
            default => 'bg-gray-100 text-gray-700 border border-gray-200',
        };
    }

    public function getAttachmentUrlAttribute(): ?string
    {
        if (!$this->attachment_path) {
            return null;
        }
        return Storage::disk('local')->exists($this->attachment_path)
            ? route('admin.attendance-requests.attachment', $this->id)
            : null;
    }
}
