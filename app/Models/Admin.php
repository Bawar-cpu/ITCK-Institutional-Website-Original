<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
class Admin extends Authenticatable
{
    use HasFactory;
    protected $fillable = [
        'super_admin_id',
        'name',
        'email',
        'password',
        'phone',
        'role',
        'profile_photo',
    ];
protected $hidden = [
        'password',
        'remember_token',
    ];
    //  Belongs to SuperAdmin
    public function superAdmin()
    {
        return $this->belongsTo(SuperAdmin::class);
    }

    //  Has many Departments
    public function departments()
    {
        return $this->hasMany(Department::class);
    }

    //  Has many Teachers
    public function teachers()
    {
        return $this->hasMany(Teacher::class);
    }
}
