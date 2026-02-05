<?php

namespace Src\Teacher\Domain\Repositories;

use Src\Teacher\Infrastructure\Models\ContentModel;

interface ContentRepositoryInterface
{
    public function create(array $data): ContentModel;
    public function findById(int $id): ?ContentModel;
    public function getByChapter(int $chapterId): array;
}