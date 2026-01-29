<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Document;
use Smalot\PdfParser\Parser; // pour extraire les PDFs
use Barryvdh\DomPDF\Facade\Pdf; 
class PlagiarismController extends Controller
{
    public function check(Request $request)
    {
        // Validation des champs
        $request->validate([
            'nom' => 'required|string',
            'contenu' => 'nullable|string',
            'file' => 'nullable|file|mimes:txt,docx,pdf'
        ]);

        // Récupérer le texte : priorise le contenu brut, sinon lit le fichier
        $texte = $request->input('contenu');
     if (!$texte && $request->hasFile('file')) {
    $f = $request->file('file');
    $ext = strtolower($f->getClientOriginalExtension());

    if ($ext === 'txt') {
        $texte = $f->getContent();
    } elseif ($ext === 'pdf') {
        // Extraire le texte du PDF
        try {
            $parser = new \Smalot\PdfParser\Parser();
            $pdf = $parser->parseFile($f->getRealPath());
            $texte = $pdf->getText();
        } catch (\Exception $e) {
            return response()->json(['error' => 'Erreur lors de la lecture du PDF : ' . $e->getMessage()], 500);
        }
    } else {
        return response()->json(['error' => 'Format non supporté (seuls .txt et .pdf)'], 422);
    }
}


        $texte = trim((string)$texte);

        // Comparer avec les documents existants
        $maxSim = 0;
        $bestDocId = null;

        foreach (Document::all() as $doc) {
            $sim = $this->levenshteinSimilarity($texte, $doc->contenu);
            if ($sim > $maxSim) {
                $maxSim = $sim;
                $bestDocId = $doc->id;
            }
        }

        // Sauvegarder le document soumis
        $document = Document::create([
            'nom' => $request->nom,
            'contenu' => $texte,
            'taux_similarite' => $maxSim * 100,
        ]);

        return response()->json([
            'message' => 'Analyse terminée',
            'taux_similarite' => round($maxSim * 100, 2),
            'meilleur_doc_id' => $bestDocId,
        ]);
    }

    /**
     * Calcul de similarité basé sur Levenshtein pour tout le texte.
     */
    private function levenshteinSimilarity(string $a, string $b): float
    {
        if ($a === '' || $b === '') return 0.0;

        $dist = levenshtein($a, $b);
        $maxLen = max(strlen($a), strlen($b));
        if ($maxLen === 0) return 1.0;

        return 1 - ($dist / $maxLen);
    }

public function exportPdf()
    {
        $documents = Document::all();
        $pdf = Pdf::loadView('admin.pdf.documents', compact('documents'));
        return $pdf->download('rapport_plagiat.pdf'); // ou ->stream() pour afficher dans le navigateur
    }






}
