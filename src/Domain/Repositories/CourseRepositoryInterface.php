<?php

namespace Src\Domain\Repositories;

interface CourseRepositoryInterface
{
    public function create(array $data);
    public function assignTeacher(int $courseId, int $teacherId);
    public function getByTeacher(int $teacherId);
    public function find(int $id);
}
