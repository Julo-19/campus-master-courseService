<?php

namespace Src\Presentation\Controllers;

use Src\Application\UseCases\GetTeacherCoursesUseCase;

class TeacherCourseController
{
    public function myCourses(GetTeacherCoursesUseCase $useCase)
    {
        $teacherId = auth()->id();

        return response()->json(
            $useCase->execute($teacherId)
        );
    }
}
