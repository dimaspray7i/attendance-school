<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class StudentSubmission extends Model
{
    use HasFactory;

    protected $fillable = [
        'submission_code',
        'uuid',
        'source',
        'submitter_user_id',
        'status',
        'rejection_note',
        'reviewed_by',
        'reviewed_at',
        'approved_student_id',
        'nis',
        'nisn',
        'full_name',
        'nickname',
        'gender',
        'birth_place',
        'birth_date',
        'class_id',
        'academic_year_id',
        'address',
        'phone',
        'student_email',
        'initial_student_password',
        'parent_nik',
        'parent_name',
        'parent_relationship',
        'parent_phone',
        'parent_email',
        'parent_address',
        'parent_occupation',
        'initial_parent_password',
    ];

    protected function casts(): array
    {
        return [
            'birth_date'  => 'date',
            'reviewed_at' => 'datetime',
        ];
    }

    protected static function booted()
    {
        static::creating(function ($model) {
            if (empty($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
            if (empty($model->submission_code)) {
                $model->submission_code = 'SUB-' . date('Ymd') . '-' . strtoupper(Str::random(5));
            }
        });
    }

    // Relationships
    public function submitter()
    {
        return $this->belongsTo(User::class, 'submitter_user_id');
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function approvedStudent()
    {
        return $this->belongsTo(Student::class, 'approved_student_id');
    }

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class, 'academic_year_id');
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->whereIn('status', ['submitted', 'reviewing']);
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    // Badges & Labels
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'draft'     => 'Draft',
            'submitted' => 'Menunggu Verifikasi',
            'reviewing' => 'Sedang Direview',
            'approved'  => 'Disetujui',
            'rejected'  => 'Ditolak',
            default     => ucfirst($this->status),
        };
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'draft'     => 'bg-gray-100 text-gray-700 border border-gray-200',
            'submitted' => 'bg-amber-50 text-amber-700 border border-amber-200',
            'reviewing' => 'bg-sky-50 text-sky-700 border border-sky-200',
            'approved'  => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
            'rejected'  => 'bg-rose-50 text-rose-700 border border-rose-200',
            default     => 'bg-gray-100 text-gray-700',
        };
    }

    public function getStatusBadgeAttribute(): string
    {
        return '<span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider ' . $this->status_badge_class . '">' . $this->status_label . '</span>';
    }

    public function getBadgeSourceAttribute(): string
    {
        $map = [
            'form_public'  => ['label' => 'Form Publik', 'class' => 'bg-sky-50 text-sky-700 border border-sky-200'],
            'form_admin'   => ['label' => 'Admin Input', 'class' => 'bg-brand-bg text-brand-dark border border-brand-border'],
            'excel_import' => ['label' => 'Excel Import', 'class' => 'bg-emerald-50 text-emerald-700 border border-emerald-200'],
            'form_student' => ['label' => 'Mandiri Siswa', 'class' => 'bg-purple-50 text-purple-700 border border-purple-200'],
            'form_parent'  => ['label' => 'Mandiri Wali', 'class' => 'bg-amber-50 text-amber-700 border border-amber-200'],
        ];
        $info = $map[$this->source] ?? ['label' => $this->source, 'class' => 'bg-gray-100 text-gray-600'];
        return '<span class="px-2 py-0.5 rounded text-[10px] font-bold ' . $info['class'] . '">' . $info['label'] . '</span>';
    }

    public function isApproved(): bool { return $this->status === 'approved'; }
    public function isRejected(): bool { return $this->status === 'rejected'; }
    public function isPending(): bool  { return in_array($this->status, ['submitted', 'reviewing']); }
}
