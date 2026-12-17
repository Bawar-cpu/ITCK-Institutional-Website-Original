<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lab extends Model
{
    use HasFactory;

    protected $fillable = [
        'department_id',
        'head_teacher_id',
        'name',
        'description',
        'location',
        'image',
    ];

    // 🔗 Belongs to Department
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    // 🔗 Belongs to Head Teacher
    public function headTeacher()
    {
        return $this->belongsTo(Teacher::class, 'head_teacher_id');
    }
}
