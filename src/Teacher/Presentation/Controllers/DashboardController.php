<?php
namespace Src\Teacher\Presentation\Controllers;

use Illuminate\Routing\Controller;
use Src\Teacher\Application\UseCases\GetAssignedCoursesUseCase;

class DashboardController extends Controller
{
    public function __construct(private GetAssignedCoursesUseCase $useCase) {}

    public function index()
    {
        $teacherId = auth()->id(); // ID de l’enseignant connecté
        $courses = $this->useCase->execute($teacherId);
        return response()->json($courses);
    }
}
