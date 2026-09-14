<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Publication;
use Illuminate\Http\Request;

class PublicPublicationController extends Controller
{
    public function index(Request $request)
    {
        $publications = Publication::with('authors')
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    $q->where('title', 'like', '%' . $request->search . '%')
                      ->orWhere('journal_name', 'like', '%' . $request->search . '%');
                });
            })
            ->orderByDesc('publication_year')
            ->paginate(10)
            ->withQueryString();

        return view('publications.index', compact('publications'));
    }

    public function show(Publication $publication)
    {
        $publication->load('authors');

        return view('publications.show', compact('publication'));
    }
}