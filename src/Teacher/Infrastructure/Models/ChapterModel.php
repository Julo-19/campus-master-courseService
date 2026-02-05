<?php

namespace Src\Teacher\Infrastructure\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ChapterModel extends Model
{
    protected $fillable = ['course_id','title','description'];

    public function contents(): HasMany
    {
        return $this->hasMany(ContentModel::class, 'chapter_id');
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(AssignmentModel::class, 'chapter_id');
    }
}
