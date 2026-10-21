<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParentProfile extends Model
{
    use HasFactory;

    // Tentukan nama tabel secara eksplisit
    protected $table = 'parents';

    protected $fillable = [
        'user_id',
        'nik',
        'full_name',
        'relationship',
        'phone',
        'email',
        'address',
        'occupation',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function students()
    {
        return $this->belongsToMany(Student::class, 'parent_student', 'parent_id', 'student_id');
    }

    public function linkedStudents()
    {
        return $this->hasMany(Student::class, 'parent_nik', 'nik');
    }
}