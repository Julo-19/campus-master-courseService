<?php

namespace Src\Teacher\Infrastructure\Persistence;

use Src\Teacher\Domain\Repositories\CourseRepositoryInterface;
use Src\Teacher\Infrastructure\Models\CourseModel;

class EloquentCourseRepository implements CourseRepositoryInterface
{
    /**
     * Récupère les cours assignés à un enseignant
     */
    public function getByTeacherId(int $teacherId): array
    {
        // Eloquent renvoie une Collection
        $courses = CourseModel::where('teacher_id', $teacherId)->get();

        // Convertir en tableau pour respecter le type de retour
        return $courses->toArray();
    }
}
