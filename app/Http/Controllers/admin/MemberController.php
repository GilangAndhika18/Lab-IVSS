<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\Position;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MemberController extends Controller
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
                      ->orWhere('identifier', 'like', "%{$search}%")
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
            'name'               => 'required|string|max:255',
            'position_id'        => 'required|exists:positions,id',
            'identifier'         => 'required|string|max:50',
            'email'              => 'required|email|max:255|unique:members,email',
            'google_scholar_url' => 'nullable|url',
            'sinta_url'          => 'nullable|url',
            'cropped_avatar'     => 'nullable|string',
            'is_active'          => 'nullable|boolean',
        ]);

        // Tangani Upload Avatar (Base64 atau Normal File)
        $avatarPath = $this->handleAvatarUpload($request);
        if ($avatarPath) {
            $validated['avatar'] = $avatarPath;
        }

        // Hapus cropped_avatar dari array $validated agar tidak dicoba diinsert ke kolom database yang tak ada
        unset($validated['cropped_avatar']);

        // Konversi checkbox ke boolean murni
        $validated['is_active'] = $request->boolean('is_active');

        Member::create($validated);

        return redirect()->route('admin.members.index')->with('success', 'Data member berhasil ditambahkan.');
    }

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
            'name'               => 'required|string|max:255',
            'position_id'        => 'required|exists:positions,id',
            'identifier'         => 'required|string|max:50',
            'email'              => 'required|email|max:255|unique:members,email,' . $member->id,
            'google_scholar_url' => 'nullable|url',
            'sinta_url'          => 'nullable|url',
            'avatar'             => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'cropped_avatar'     => 'nullable|string', // <-- DITAMBAHKAN agar tidak hilang saat update
            'is_active'          => 'nullable|boolean',
        ]);

        // Tangani Update Avatar & Hapus Gambar Lama Jika Ada Gambar Baru
        $newAvatarPath = $this->handleAvatarUpload($request);
        if ($newAvatarPath) {
            $this->deleteAvatarFile($member->avatar);
            $validated['avatar'] = $newAvatarPath;
        }

        // Hapus cropped_avatar dari array $validated
        unset($validated['cropped_avatar']);

        // Konversi checkbox ke boolean murni
        $validated['is_active'] = $request->boolean('is_active');

        $member->update($validated);

        return redirect()->route('admin.members.index')->with('success', 'Data member berhasil diperbarui.');
    }

    public function destroy(Member $member)
    {
        $this->deleteAvatarFile($member->avatar);
        $member->delete();

        return redirect()->route('admin.members.index')->with('success', 'Data member berhasil dihapus.');
    }

    /**
     * Helper privat untuk memproses upload avatar (Base64 Cropped / Regular File)
     */
    private function handleAvatarUpload(Request $request): ?string
    {
        // Prioritas 1: Gambar hasil crop (Base64)
        if ($request->filled('cropped_avatar')) {
            return $this->uploadBase64Avatar($request->input('cropped_avatar'));
        }

        // Prioritas 2: Upload file biasa tanpa crop
        if ($request->hasFile('avatar')) {
            return $request->file('avatar')->store('avatars', 'public');
        }

        return null;
    }

    /**
     * Helper privat untuk mengunggah gambar Base64 dari Cropper.js
     */
    private function uploadBase64Avatar(string $base64Image): ?string
    {
        // Validasi format data URL
        if (!preg_match('/^data:image\/(\w+);base64,/', $base64Image, $matches)) {
            return null;
        }

        $extension = strtolower($matches[1]);
        if ($extension === 'jpeg') {
            $extension = 'jpg';
        }

        // Ambil payload base64 setelah tanda koma
        $imageData = substr($base64Image, strpos($base64Image, ',') + 1);
        $decodedData = base64_decode($imageData);

        if ($decodedData === false) {
            return null;
        }

        $fileName = 'avatars/' . Str::random(20) . '.' . $extension;
        Storage::disk('public')->put($fileName, $decodedData);

        return $fileName;
    }

    /**
     * Helper privat untuk menghapus file avatar dari storage public
     */
    private function deleteAvatarFile(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}