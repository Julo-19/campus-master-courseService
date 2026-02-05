<?php

namespace Src\Teacher\Domain\Repositories;

interface CourseRepositoryInterface
{
    public function getByTeacherId(int $teacherId): array;
}
