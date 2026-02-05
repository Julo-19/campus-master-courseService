<?php

namespace Src\Teacher\Application\UseCases;

use Src\Teacher\Domain\Repositories\CourseRepositoryInterface;

class GetAssignedCoursesUseCase
{
    private CourseRepositoryInterface $courseRepository;

    public function __construct(CourseRepositoryInterface $courseRepository)
    {
        $this->courseRepository = $courseRepository;
    }

    /**
     * Récupère tous les cours assignés à un enseignant
     */
    public function execute(int $teacherId)
    {
        return $this->courseRepository->getByTeacherId($teacherId);
    }
}