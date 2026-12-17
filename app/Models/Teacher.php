<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Foundation\Auth\User as Authenticatable;
class Teacher extends Authenticatable
{
    use HasFactory;

    protected $fillable = [
        'department_id',
        'admin_id',
        'name',
        'email',
        'password',
        'phone',
        'designation',
        'specialization',
        'profile_photo',
    ];
        protected $hidden = ['password'];

    protected $casts = ['email_verified_at' => 'datetime'];

    //  Belongs to Department
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    //  Belongs to Admin
    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }

    //  Has many Research Projects
    public function researchings()
    {
        return $this->hasMany(Researching::class);
    }


    public function headTeacher()
    {
        return $this->belongsTo(Teacher::class, 'head_teacher_id');
    }
    //  Heads many Labs
    public function headLabs()
    {
        return $this->hasMany(Lab::class, 'head_teacher_id');
    }
}
