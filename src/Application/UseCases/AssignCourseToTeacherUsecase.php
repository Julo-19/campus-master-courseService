<?php

namespace Src\Application\UseCases;

use Src\Domain\Repositories\CourseRepositoryInterface;

class AssignCourseToTeacherUseCase
{
    public function __construct(
        private CourseRepositoryInterface $repository
    ) {}

    public function execute(int $courseId, int $teacherId)
    {
        return $this->repository->assignTeacher($courseId, $teacherId);
    }
}
