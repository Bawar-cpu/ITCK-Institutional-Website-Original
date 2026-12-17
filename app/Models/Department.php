<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;

    protected $fillable = [
        'admin_id',
        'name',
        'description',
        'image',
    ];

    //  Belongs to Admin
    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }

    //  Has many Teachers
     // Relationship with Teacher (که تاسو د استادانو جدول لرئ)
    public function teachers()
    {
        return $this->hasMany(Teacher::class, 'department_id', 'id');
    }
    //  Has many Labs
    public function labs()
    {
        return $this->hasMany(Lab::class);
    }

    //  Has many Research Projects
    public function researchProjects()
    {
        return $this->hasMany(Researching::class);
    }
  public function students()
    {
        return $this->hasMany(Student::class);
    }
}

