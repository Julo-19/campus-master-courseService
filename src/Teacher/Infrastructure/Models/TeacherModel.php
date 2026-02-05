<?php

namespace  Src\Teacher\Infrastructure\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class TeacherModel extends Authenticatable
{
    protected $table = 'users_cm'; 

    protected $fillable = [
        'name',
        'email',
        'password',
        'api_token', 
        'role',
        'status',
    ];

    protected $hidden = [
        'password',
        'api_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];   

}