<?php

namespace Src\Teacher\Infrastructure\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CourseModel extends Model
{
    protected $table = 'teacher_courses';
    protected $fillable = 
    [
        'title',
        'description',
        'teacher_id',
        'status'
    ];

    public function chapters(): HasMany
    {
        return $this->hasMany(ChapterModel::class, 'course_id');
    }
}
