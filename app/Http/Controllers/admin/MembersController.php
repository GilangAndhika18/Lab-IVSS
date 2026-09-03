<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\Position;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class MembersController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $positionId = $request->query('position_id');
        $sortBy = $request->query('sort_by', 'created_at');
        $sortOrder = $request->query('sort_order', 'desc');

        $members = Member::with('position')
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('identifier', 'like', "%{$search}%") // Disesuaikan: identifier
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($positionId, function ($query, $positionId) {
                return $query->where('position_id', $positionId);
            })
            ->when(in_array($sortBy, ['name']), function ($query) use ($sortBy, $sortOrder) {
                return $query->orderBy($sortBy, $sortOrder === 'desc' ? 'desc' : 'asc');
            }, function ($query) {
                return $query->latest();
            })
            ->paginate(10)
            ->withQueryString();

        $positions = Position::orderBy('name', 'asc')->get();

        return view('admin.members.index', compact('members', 'search', 'positions', 'positionId'));
    }

    public function create()
    {
        $positions = Position::orderBy('name', 'asc')->get();
        return view('admin.members.create', compact('positions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'position_id'        => 'nullable|exists:positions,id',
            'name'               => 'required|string|max:255',
            'identifier'         => 'nullable|string|max:50', // Disesuaikan: identifier (NIP/NIM)
            'email'              => 'nullable|email|max:255',
            'avatar'             => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'google_scholar_url' => 'nullable|url',
            'sinta_url'          => 'nullable|url', // Disesuaikan: sinta_url dari model
            'is_active'          => 'boolean',
        ]);

        // Prioritas 1: Jika ada avatar hasil crop (Base64)
        if ($request->filled('cropped_avatar')) {
            $validated['avatar'] = $this->uploadBase64Avatar($request->input('cropped_avatar'));
        } 
        // Prioritas 2: Upload file biasa tanpa crop
        elseif ($request->hasFile('avatar')) {
            $validated['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $validated['is_active'] = $request->has('is_active');

        Member::create($validated);

        return redirect()->route('admin.members.index')->with('success', 'Data member berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail informasi member beserta relasi publikasi terkait.
     */
    public function show(Member $member)
    {
        $member->load([
            'position',
            'publications' => function ($query) {
                $query->orderBy('publications.publication_year', 'desc')
                      ->orderBy('publication_authors.author_order', 'asc');
            }
        ]);

        return view('admin.members.show', compact('member'));
    }

    public function edit(Member $member)
    {
        $positions = Position::orderBy('name', 'asc')->get();
        return view('admin.members.edit', compact('member', 'positions'));
    }

    public function update(Request $request, Member $member)
    {
        $validated = $request->validate([
            'position_id'        => 'nullable|exists:positions,id',
            'name'               => 'required|string|max:255',
            'identifier'         => 'nullable|string|max:50', // Disesuaikan: identifier
            'email'              => 'nullable|email|max:255',
            'avatar'             => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'google_scholar_url' => 'nullable|url',
            'sinta_url'          => 'nullable|url', // Disesuaikan: sinta_url
            'is_active'          => 'boolean',
        ]);

        // Prioritas 1: Update avatar hasil crop (Base64)
        if ($request->filled('cropped_avatar')) {
            if ($member->avatar && Storage::disk('public')->exists($member->avatar)) {
                Storage::disk('public')->delete($member->avatar);
            }
            $validated['avatar'] = $this->uploadBase64Avatar($request->input('cropped_avatar'));
        } 
        // Prioritas 2: Update avatar file biasa
        elseif ($request->hasFile('avatar')) {
            if ($member->avatar && Storage::disk('public')->exists($member->avatar)) {
                Storage::disk('public')->delete($member->avatar);
            }
            $validated['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $validated['is_active'] = $request->has('is_active');

        $member->update($validated);

        return redirect()->route('admin.members.index')->with('success', 'Data member berhasil diperbarui.');
    }

    public function destroy(Member $member)
    {
        if ($member->avatar && Storage::disk('public')->exists($member->avatar)) {
            Storage::disk('public')->delete($member->avatar);
        }

        $member->delete();

        return redirect()->route('admin.members.index')->with('success', 'Data member berhasil dihapus.');
    }

    /**
     * Helper privat untuk mengunggah gambar Base64 dari Cropper.js
     */
    private function uploadBase64Avatar(string $base64Image): string
    {
        preg_match('/data:image\/(?<extension>[\w]+);base64,/', $base64Image, $matches);
        $extension = $matches['extension'] ?? 'jpg';

        if ($extension === 'jpeg') {
            $extension = 'jpg';
        }

        @list(, $fileData) = explode(';', $base64Image);
        @list(, $fileData) = explode(',', $fileData);

        $fileName = 'avatars/' . Str::random(20) . '.' . $extension;
        Storage::disk('public')->put($fileName, base64_decode($fileData));

        return $fileName;
    }
}