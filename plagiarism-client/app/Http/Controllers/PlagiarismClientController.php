<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PlagiarismClientController extends Controller
{
    public function form()
    {
        return view('check'); // resources/views/check.blade.php
    }

    public function submit(Request $request)
    {
        $request->validate([
            'nom' => 'required|string',
            'contenu' => 'nullable|string',
            'file' => 'nullable|file|mimes:txt,pdf'
        ]);

        $serverUrl = config('services.plagiarism_server.url'); // ex: http://127.0.0.1:8000/api/check-plagiat

        $multipart = [];

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $multipart[] = [
                'name' => 'file',
                'contents' => fopen($file->getRealPath(), 'r'),
                'filename' => $file->getClientOriginalName(),
            ];
        } else {
            $multipart[] = ['name' => 'contenu', 'contents' => $request->contenu ?? ''];
        }

        // ajouter le nom
        $multipart[] = ['name' => 'nom', 'contents' => $request->nom];

        // Utiliser Guzzle directement via Http::withOptions
        $response = Http::withHeaders([
            'Accept' => 'application/json',
        ])->asMultipart()->post($serverUrl, $multipart);

        if ($response->successful()) {
            $data = $response->json();
            return back()->with('result', $data);
        }

        return back()->withErrors(['server' => 'Erreur serveur: ' . $response->body()]);
    }
}
