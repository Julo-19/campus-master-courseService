<?php

namespace Src\Teacher\Presentation\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Src\Teacher\Application\UseCases\GetAssignedCoursesUseCase;

class TeacherCourseController extends Controller
{
    private GetAssignedCoursesUseCase $getAssignedCourses;

    public function __construct(GetAssignedCoursesUseCase $getAssignedCourses)
    {
        $this->getAssignedCourses = $getAssignedCourses;
    }

    /**
     * Récupère les cours assignés à l'enseignant connecté
     */
    public function index(Request $request)
    {
        // Vérifie si le middleware a injecté l'enseignant
        if (! $request->has('teacher') || ! isset($request->teacher['id'])) {
            return response()->json([
                'status' => 'error',
                'message' => "Impossible de récupérer l'ID de l'enseignant"
            ], 401);
        }

        $teacherId = (int) $request->teacher['id'];

        $courses = $this->getAssignedCourses->execute($teacherId);

        return response()->json([
            'status' => 'success',
            'data' => $courses
        ]);
    }
}