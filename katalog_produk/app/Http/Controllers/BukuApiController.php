<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class BukuApiController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->input('q', 'laskar pelangi');

        $response = Http::get('https://openlibrary.org/search.json', [
            'q' => $query,
        ]);

        $books = $response->successful() ? ($response->json('docs') ?? []) : [];

        return view('katalog.api_buku', [
            'books' => $books,
            'query' => $query,
        ]);
    }
}