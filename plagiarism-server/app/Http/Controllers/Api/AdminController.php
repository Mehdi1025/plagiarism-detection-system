<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Document;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // Liste de tous les documents
    public function index()
    {
        $documents = Document::orderBy('created_at', 'desc')->get();
        return response()->json($documents);
    }

    // Supprimer un document
    public function destroy($id)
    {
        $doc = Document::find($id);
        if (!$doc) {
            return response()->json(['error' => 'Document introuvable'], 404);
        }

        $doc->delete();
        return response()->json(['message' => 'Document supprimé']);
    }

    // (Optionnel) relancer une réanalyse
    public function reanalyze($id)
    {
        $doc = Document::find($id);
        if (!$doc) {
            return response()->json(['error' => 'Document introuvable'], 404);
        }

        // Ici, tu pourrais recalculer la similarité avec les autres documents
        return response()->json(['message' => 'Réanalyse simulée', 'document' => $doc]);
    }
}
