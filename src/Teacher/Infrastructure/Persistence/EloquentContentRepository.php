<?php

namespace Src\Teacher\Infrastructure\Persistence;

use Src\Teacher\Domain\Repositories\ContentRepositoryInterface;
use Src\Teacher\Infrastructure\Models\ContentModel;

class EloquentContentRepository implements ContentRepositoryInterface
{
    public function create(array $data): ContentModel
    {
        return ContentModel::create($data);
    }

    public function findById(int $id): ?ContentModel
    {
        return ContentModel::find($id);
    }

    public function getByChapter(int $chapterId): array
    {
        return ContentModel::where('chapter_id', $chapterId)->get()->toArray();
    }
}