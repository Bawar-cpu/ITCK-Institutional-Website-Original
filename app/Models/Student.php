<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;


    protected $table = 'students';


    protected $fillable = [
        'name',
        'email',
        'achivment',
        'Hire_date',
        'specialization',
        'status',
        'department_id',
        'gpa',
        'image',
    ];

    protected $casts = [
        'Hire_date' => 'date',
    ];

    /**
     * ✅ Relationship: Each student belongs to one department.
     */
    public function department()
    {
        return $this->belongsTo(Department::class);
    }
}
