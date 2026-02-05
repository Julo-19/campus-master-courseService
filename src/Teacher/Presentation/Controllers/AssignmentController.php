<?php

namespace Src\Teacher\Presentation\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Src\Teacher\Application\UseCases\AddAssignmentUseCase;

class AssignmentController extends Controller
{
    private AddAssignmentUseCase $useCase;

    public function __construct(AddAssignmentUseCase $useCase)
    {
        $this->useCase = $useCase;
    }

    /**
     * Créer un devoir pour un chapitre
     */
    public function store(Request $request)
    {
        // 1 Validation de la requête
        $request->validate([
            'chapter_id' => 'required|integer',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
        ]);

        // Exécution du use case
        $assignment = $this->useCase->execute([
            'chapter_id' => $request->chapter_id,
            'title' => $request->title,
            'description' => $request->description,
            'due_date' => $request->due_date,
        ]);

        // Retourne la réponse
        return response()->json([
            'status' => 'success',
            'message' => 'Devoir créé avec succès',
            'data' => $assignment,
        ]);
    }
}