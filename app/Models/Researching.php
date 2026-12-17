<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Researching extends Model
{
    use HasFactory;


    protected $fillable = [
        'teacher_id',
        'department_id',
        'title',
        'description',
        'file_path',
        'cover_image',
        'research_type',
        'status',
    ];

    //  Belongs to Teacher
    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

    //  Belongs to Department
    public function department()
    {
        return $this->belongsTo(Department::class);
    }
}


