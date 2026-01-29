<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AdminClientController extends Controller
{
    public function dashboard()
    {
        $serverUrl = config('services.plagiarism_server.url_admin') ?? 'http://127.0.0.1:8000/api/admin/documents';
        $response = Http::get($serverUrl);

        $documents = $response->successful() ? $response->json() : [];

        return view('admin.dashboard', compact('documents'));
    }

    public function delete($id)
    {
        $serverUrl = "http://127.0.0.1:8000/api/admin/documents/{$id}";
        Http::delete($serverUrl);
        return back();
    }
}
