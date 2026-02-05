<?php

namespace Src\Infrastructure\Models;

use Illuminate\Database\Eloquent\Model;

class CourseModel extends Model
{
    protected $table = 'courses';

    protected $fillable = [
        'title',
        'description',
        'teacher_id',
        'status',
    ];
}
