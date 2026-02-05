<?php

namespace Src\Teacher\Domain\Repositories;

use Src\Teacher\Infrastructure\Models\ChapterModel;

interface ChapterRepositoryInterface
{
    public function create(array $data): ChapterModel;
    public function findById(int $id): ?ChapterModel;
    public function getByCourse(int $courseId): array;
}