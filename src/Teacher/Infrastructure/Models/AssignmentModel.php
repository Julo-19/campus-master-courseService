<?php

namespace Src\Teacher\Infrastructure\Models;

use Illuminate\Database\Eloquent\Model;

class AssignmentModel extends Model
{
    protected $fillable = ['chapter_id','title','description','due_date'];
}
