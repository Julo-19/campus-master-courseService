<?php

namespace Src\Teacher\Infrastructure\Persistence;

use Src\Teacher\Domain\Repositories\AssignmentRepositoryInterface;
use Src\Teacher\Infrastructure\Models\AssignmentModel;

class EloquentAssignmentRepository implements AssignmentRepositoryInterface
{
    public function create(array $data): AssignmentModel
    {
        return AssignmentModel::create($data);
    }

    public function findById(int $id): ?AssignmentModel
    {
        return AssignmentModel::find($id);
    }

    public function getByChapter(int $chapterId): array
    {
        return AssignmentModel::where('chapter_id', $chapterId)->get()->toArray();
    }
}