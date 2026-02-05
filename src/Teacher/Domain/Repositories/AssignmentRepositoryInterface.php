<?php

namespace Src\Teacher\Domain\Repositories;

use Src\Teacher\Infrastructure\Models\AssignmentModel;

interface AssignmentRepositoryInterface
{
    public function create(array $data): AssignmentModel;
    public function findById(int $id): ?AssignmentModel;
    public function getByChapter(int $chapterId): array;
}
