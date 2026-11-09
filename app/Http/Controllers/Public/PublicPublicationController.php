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

        if ($request->ajax()) {
            return response()->json([
                'html' => view(
                    'publications.partials.list',
                    compact('publications')
                )->render(),
            ]);
        }

        return view('publications.index', compact('publications'));
    }
}