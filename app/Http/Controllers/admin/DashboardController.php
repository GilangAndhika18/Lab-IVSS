<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\Member;
use App\Models\Publication;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMembers      = Member::count();
        $totalPublications = Publication::count();
        $totalGalleries    = Gallery::count();

        $publicationTypeColors = [
            '#2563eb',
            '#0d9488',
            '#f59e0b',
            '#8b5cf6',
            '#e11d48',
            '#0891b2',
        ];

        $publicationTypeCounts = Publication::query()
            ->selectRaw("COALESCE(NULLIF(TRIM(publication_type), ''), 'Lainnya') as publication_type, COUNT(*) as total")
            ->groupByRaw("COALESCE(NULLIF(TRIM(publication_type), ''), 'Lainnya')")
            ->orderBy('publication_type')
            ->get()
            ->map(function (Publication $publication, int $index) use ($publicationTypeColors): array {
                return [
                    'label' => $publication->publication_type,
                    'value' => (int) $publication->total,
                    'color' => $publicationTypeColors[$index % count($publicationTypeColors)],
                ];
            })
            ->values();
        
        $memberPublicationCounts = Member::query()
            ->withCount('publications')
            ->orderByDesc('publications_count')
            ->get()
            ->map(function (Member $member): array {
                return [
                    'label' => $member->name,
                    'value' => (int) $member->publications_count,
                ];
            })
            ->values();

        $latestPublications = Publication::with('authors')
            ->latest()
            ->take(4)
            ->get();

        $latestMembers = Member::with('position')
            ->latest()
            ->take(4)
            ->get();

        return view('admin.dashboard.index', compact(
            'totalMembers',
            'totalPublications',
            'totalGalleries',
            'publicationTypeCounts',
            'memberPublicationCounts',
            'latestPublications',
            'latestMembers'
        ));
    }
}