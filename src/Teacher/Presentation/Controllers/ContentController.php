<?php

namespace Src\Teacher\Presentation\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Src\Teacher\Application\UseCases\AddContentUseCase;

class ContentController extends Controller
{
    public function __construct(private AddContentUseCase $useCase) {}

    public function store(Request $request)
    {
        $request->validate([
            'chapter_id' => 'required|integer',
            'title' => 'required|string|max:255',
            'type' => 'required|string|in:pdf,video,image,text',
            'file_path' => 'nullable|string', // chemin du fichier
            'description' => 'nullable|string',
        ]);

        $content = $this->useCase->execute([
            'chapter_id' => $request->chapter_id,
            'title' => $request->title,
            'type' => $request->type,
            'file_path' => $request->file_path,
            'description' => $request->description,
        ]);

        return response()->json([
            'status' => 'success',
            'data' => $content,
        ]);
    }
}