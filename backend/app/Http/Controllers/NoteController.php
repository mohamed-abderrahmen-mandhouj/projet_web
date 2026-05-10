<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    /**
     * Lister toutes les notes de l'utilisateur connecté, triées par date décroissante.
     */
    public function index(Request $request)
    {
        $notes = $request->user()
            ->notes()
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($note) {
                return array_merge($note->toArray(), [
                    'formatted_date' => $note->created_at->format('j M Y'),
                ]);
            });

        return response()->json($notes);
    }

    /**
     * Créer une nouvelle note.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'    => 'required|string|max:100',
            'content'  => 'nullable|string',
            'priority' => 'required|in:Basse,Moyenne,Haute',
        ]);

        $note = $request->user()->notes()->create($validated);

        return response()->json(
            array_merge($note->toArray(), [
                'formatted_date' => $note->created_at->format('j M Y'),
            ]),
            201
        );
    }

    /**
     * Afficher une note spécifique.
     */
    public function show(Request $request, $id)
    {
        $note = $request->user()->notes()->find($id);

        if (!$note) {
            return response()->json(['message' => 'Note non trouvée.'], 404);
        }

        return response()->json(
            array_merge($note->toArray(), [
                'formatted_date' => $note->created_at->format('j M Y'),
            ])
        );
    }

    /**
     * Mettre à jour une note existante.
     */
    public function update(Request $request, $id)
    {
        $note = $request->user()->notes()->find($id);

        if (!$note) {
            return response()->json(['message' => 'Note non trouvée.'], 404);
        }

        $validated = $request->validate([
            'title'    => 'required|string|max:100',
            'content'  => 'nullable|string',
            'priority' => 'required|in:Basse,Moyenne,Haute',
        ]);

        $note->update($validated);

        return response()->json(
            array_merge($note->toArray(), [
                'formatted_date' => $note->created_at->format('j M Y'),
            ])
        );
    }

    /**
     * Supprimer une note.
     */
    public function destroy(Request $request, $id)
    {
        $note = $request->user()->notes()->find($id);

        if (!$note) {
            return response()->json(['message' => 'Note non trouvée.'], 404);
        }

        $note->delete();

        return response()->json(['message' => 'Note supprimée avec succès.']);
    }
}
