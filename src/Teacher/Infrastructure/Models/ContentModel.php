<?php

namespace Src\Teacher\Infrastructure\Models;

use Illuminate\Database\Eloquent\Model;

class ContentModel extends Model
{
    protected $fillable = ['chapter_id','title','type','url'];
}
