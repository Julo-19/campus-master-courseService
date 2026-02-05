<?php

namespace Src\Application\UseCases;

use Src\Domain\Repositories\CourseRepositoryInterface;

class GetTeacherCoursesUseCase
{
    public function __construct(
        private CourseRepositoryInterface $repository
    ) {}

    public function execute(int $teacherId)
    {
        return $this->repository->getByTeacher($teacherId);
    }
}
