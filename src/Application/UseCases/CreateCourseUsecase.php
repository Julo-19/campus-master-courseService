<?php

namespace Src\Application\UseCases;

use Src\Domain\Repositories\CourseRepositoryInterface;
use Src\Application\DTOs\CreateCourseDTO;

class CreateCourseUseCase
{
    public function __construct(
        private CourseRepositoryInterface $repository
    ) {}

    public function execute(CreateCourseDTO $dto)
    {
        return $this->repository->create([
            'title' => $dto->title,
            'description' => $dto->description,
            'teacher_id' => $dto->teacherId,
            'status' => $dto->status,
        ]);
    }
}
