<?php

namespace Src\Teacher\Infrastructure\Persistence;

use Src\Teacher\Domain\Repositories\ChapterRepositoryInterface;
use Src\Teacher\Infrastructure\Models\ChapterModel;

class EloquentChapterRepository implements ChapterRepositoryInterface
{
    public function create(array $data): ChapterModel
    {
        return ChapterModel::create($data);
    }

    public function findById(int $id): ?ChapterModel
    {
        return ChapterModel::find($id);
    }

    public function getByCourse(int $courseId): array
    {
        return ChapterModel::where('course_id', $courseId)->get()->toArray();
    }
}
