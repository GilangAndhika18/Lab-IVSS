<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\Publication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PublicationsController extends Controller
{
    public function index(Request $request)
    {
        $publications = Publication::query()
            ->with('authors')
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    $q->where('title', 'like', '%' . $request->search . '%')
                      ->orWhere('publisher', 'like', '%' . $request->search . '%');
                });
            })
            ->orderByDesc('publication_year')
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return response()->view(
                'admin.publications.index',
                compact('publications')
            );
        }

        return view('admin.publications.index', compact('publications'));
    }

    public function create()
    {
        $members = Member::orderBy('name')->get();

        return view('admin.publications.create', compact('members'));
    }

    public function store(Request $request)
    {
        $validated = $this->validatePublication($request);

        DB::transaction(function () use ($validated) {
            $publication = Publication::create([
                'title' => $validated['title'],
                'publication_type' => $validated['publication_type'],
                'publisher' => $validated['publisher'],
                'publication_year' => $validated['publication_year'],
                'doi' => $validated['doi'] ?? null,
                'publication_url' => $validated['publication_url'] ?? null,
            ]);

            $this->syncAuthors($publication, $validated['authors']);
        });

        if ($request->expectsJson()) {
            return response()->json([
                'message'  => 'Publikasi berhasil ditambahkan.',
                'redirect' => route('admin.publications.index'),
            ]);
        }

        return redirect()
            ->route('admin.publications.index')
            ->with('success', 'Publikasi berhasil ditambahkan.');
    }

    public function edit(Publication $publication)
    {
        $publication->load('authors');
        $members = Member::orderBy('name')->get();

        return view('admin.publications.edit', compact('publication', 'members'));
    }

    public function show(Request $request, Publication $publication)
    {
        $publication->load('authors');

        if ($request->ajax() || $request->boolean('modal')) {
            return response()->view(
                'admin.publications._detail',
                compact('publication')
            );
        }

        return view('admin.publications.show', compact('publication'));
    }

    public function update(Request $request, Publication $publication)
    {
        $validated = $this->validatePublication($request);

        DB::transaction(function () use ($publication, $validated) {
            $publication->update([
                'title' => $validated['title'],
                'publication_type' => $validated['publication_type'],
                'publisher' => $validated['publisher'],
                'publication_year' => $validated['publication_year'],
                'doi' => $validated['doi'] ?? null,
                'publication_url' => $validated['publication_url'] ?? null,
            ]);

            $this->syncAuthors($publication, $validated['authors']);
        });

        if ($request->expectsJson()) {
            return response()->json([
                'message'  => 'Publikasi berhasil diperbarui.',
                'redirect' => route('admin.publications.index'),
            ]);
        }

        return redirect()
            ->route('admin.publications.index')
            ->with('success', 'Publikasi berhasil diperbarui.');
    }

    public function destroy(Request $request, Publication $publication)
    {
        $publication->delete();

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Publikasi berhasil dihapus.']);
        }

        return redirect()
            ->route('admin.publications.index')
            ->with('success', 'Publikasi berhasil dihapus.');
    }

    private function validatePublication(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'publication_type' => ['required', 'string', 'max:225'],
            'publisher' => ['required', 'string', 'max:255'],
            'publication_year' => ['required', 'integer', 'min:1900', 'max:' . (date('Y') + 1)],
            'doi' => ['nullable', 'string', 'max:255'],
            'publication_url' => ['nullable', 'url', 'max:255'],
            'authors' => ['required', 'array', 'min:1'],
            'authors.*' => ['required', 'integer', 'distinct', Rule::exists('members', 'id')],
        ]);
    }

    private function syncAuthors(Publication $publication, array $authorIds): void
    {
        $syncData = [];

        foreach (array_values($authorIds) as $index => $memberId) {
            $syncData[$memberId] = ['author_order' => $index + 1];
        }

        $publication->authors()->sync($syncData);
    }
}