<?php

namespace Src\Teacher\Presentation\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Src\Teacher\Application\UseCases\AddChapterUseCase;

class ChapterController extends Controller
{
    public function __construct(private AddChapterUseCase $useCase) {}

    public function store(Request $request)
    {
        $request->validate([
            'course_id' => 'required|integer',
            'title' => 'required|string|max:255',
        ]);

        $chapter = $this->useCase->execute([
            'course_id' => $request->course_id,
            'title' => $request->title,
        ]);

        return response()->json([
            'status' => 'success',
            'data' => $chapter,
        ]);
    }
}