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
                      ->orWhere('publisher', 'like', '%' . $request->search . '%');
                });
            })
            ->orderByDesc('publication_year')
            ->paginate(5)
            ->withQueryString();

        return view('publications.index', compact('publications'));
    }

    public function home()
    {
        $latestPublications = Publication::with('authors')
            ->orderByDesc('publication_year')
            ->orderByDesc('created_at') // Urutkan juga berdasarkan tanggal input jika tahun sama
            ->take(4)
            ->get();

        return view('home_page.index', compact('latestPublications'));
    }
}