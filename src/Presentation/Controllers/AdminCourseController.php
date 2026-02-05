<?php

namespace Src\Presentation\Controllers;

use Illuminate\Http\Request;
use Src\Application\UseCases\CreateCourseUseCase;
use Src\Application\UseCases\AssignCourseToTeacherUseCase;
use Src\Application\DTOs\CreateCourseDTO;

class AdminCourseController
{
    public function store(Request $request, CreateCourseUseCase $useCase)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'teacher_id' => 'nullable|integer',
            'status' => 'required|in:active,inactive',
        ]);

        $dto = new CreateCourseDTO(
            $data['title'],
            $data['description'] ?? null,
            $data['teacher_id'] ?? null,
            $data['status']
        );

        $course = $useCase->execute($dto);

        return response()->json($course, 201);
    }

    public function assignTeacher($id, Request $request, AssignCourseToTeacherUseCase $useCase)
    {
        $data = $request->validate([
            'teacher_id' => 'required|integer',
        ]);

        $useCase->execute($id, $data['teacher_id']);

        return response()->json(['message' => 'Prof assigné avec succès']);
    }
}
