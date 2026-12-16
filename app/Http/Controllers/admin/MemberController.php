<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\Position;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $positionId = $request->query('position_id');
        $sortBy = $request->query('sort_by', 'name');
        $sortOrder = $request->query('sort_order', 'asc');  

        $members = Member::query()
            ->with('position')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('identifier', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($positionId, function ($query, $positionId) {
                $query->where('position_id', $positionId);
            })
            ->when(
                in_array($sortBy, ['name']),
                function ($query) use ($sortBy, $sortOrder) {
                    $query->orderBy(
                        $sortBy,
                        $sortOrder === 'desc' ? 'desc' : 'asc'
                    );
                },
                function ($query) {
                    $query->latest();
                }
            )
            ->paginate(10)
            ->withQueryString();

        $positions = Position::orderBy('name')->get();

        return view(
            'admin.members.index',
            compact('members', 'search', 'positions', 'positionId')
        );
    }

    public function create()
    {
        $positions = Position::orderBy('name')->get();

        return view('admin.members.create', compact('positions'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateMember($request);

        DB::transaction(function () use ($request, $validated) {
            // Tangani Upload Avatar (Base64 atau Normal File)
            $avatarPath = $this->handleAvatarUpload($request);

            if ($avatarPath) {
                $validated['avatar'] = $avatarPath;
            }

            // Hapus cropped_avatar dari array $validated
            unset($validated['cropped_avatar']);

            // Konversi checkbox ke boolean murni
            $validated['is_active'] = $request->boolean('is_active');

            Member::create([
                'name' => $validated['name'],
                'position_id' => $validated['position_id'],
                'identifier' => $validated['identifier'],
                'email' => $validated['email'],
                'skills' => $validated['skills'],
                'google_scholar_url' => $validated['google_scholar_url'] ?? null,
                'sinta_url' => $validated['sinta_url'] ?? null,
                'avatar' => $validated['avatar'] ?? null,
                'is_active' => $validated['is_active'],
            ]);
        });

        if ($request->expectsJson()) {
            return response()->json([
                'message'  => 'Member berhasil ditambahkan.',
                'redirect' => route('admin.members.index'),
            ]);
        }

        return redirect()
            ->route('admin.members.index')
            ->with('success', 'Data member berhasil ditambahkan.');
    }

    public function show(Request $request, Member $member)
    {
        $member->load([
            'position',
            'publications' => function ($query) {
                $query->orderBy('publications.publication_year', 'desc')
                    ->orderBy('publication_authors.author_order', 'asc');
            },
        ]);

        if ($request->ajax() || $request->boolean('modal')) {
            return response()->view(
                'admin.members._detail',
                compact('member')
            );
        }

        return view('admin.members.show', compact('member'));
    }

    public function edit(Request $request, Member $member)
    {
        $positions = Position::orderBy('name')->get();

        if ($request->boolean('modal')) {
            return view('admin.members._edit_modal', compact('member', 'positions'));
        }

        return view(
            'admin.members.edit',
            compact('member', 'positions')
        );
    }

    public function update(Request $request, Member $member)
    {
        $validated = $this->validateMember($request, $member);

        DB::transaction(function () use ($request, $member, $validated) {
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

            $member->update([
                'name' => $validated['name'],
                'position_id' => $validated['position_id'],
                'identifier' => $validated['identifier'],
                'email' => $validated['email'],
                'skills' => $validated['skills'],
                'google_scholar_url' => $validated['google_scholar_url'] ?? null,
                'sinta_url' => $validated['sinta_url'] ?? null,
                'avatar' => $validated['avatar'] ?? $member->avatar,
                'is_active' => $validated['is_active'],
            ]);
        });

        if ($request->expectsJson()) {
            return response()->json([
                'message'  => 'Member berhasil diperbarui.',
                'redirect' => route('admin.members.index'),
            ]);
        }

        return redirect()
            ->route('admin.members.index')
            ->with('success', 'Data member berhasil diperbarui.');
    }

    public function destroy(Member $member)
    {
        $avatarPath = $member->avatar;

        DB::transaction(function () use ($member) {
            $member->delete();
        });

        // Hapus avatar setelah penghapusan database berhasil
        $this->deleteAvatarFile($avatarPath);

        if (request()->expectsJson()) {
            return response()->json([
                'message' => 'Data member berhasil dihapus.',
                'redirect' => route('admin.members.index'),
            ]);
        }

        return redirect()
            ->route('admin.members.index')
            ->with('success', 'Data member berhasil dihapus.');
    }

    private function validateMember(
        Request $request,
        ?Member $member = null
    ): array {
        return $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'position_id' => [
                'required',
                Rule::exists('positions', 'id'),
            ],

            'identifier' => [
                'required',
                'string',
                'max:50',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('members', 'email')
                    ->ignore($member?->id),
            ],

            'skills' => [
                'required',
                'string',
                'max:255',
            ],

            'google_scholar_url' => [
                'nullable',
                'url',
            ],

            'sinta_url' => [
                'nullable',
                'url',
            ],

            'avatar' => [
                'nullable',
                'image',
                'mimes:jpeg,png,jpg,webp',
                'max:2048',
            ],

            'cropped_avatar' => [
                'nullable',
                'string',
            ],

            'is_active' => [
                'nullable',
                'boolean',
            ],
        ]);
    }

    private function handleAvatarUpload(Request $request): ?string
    {
        if ($request->filled('cropped_avatar')) {
            return $this->uploadBase64Avatar(
                $request->input('cropped_avatar')
            );
        }

        if ($request->hasFile('avatar')) {
            return $request->file('avatar')->store('avatars', 'public');
        }

        return null;
    }

    private function uploadBase64Avatar(string $base64Image): string
    {
        // Validasi format data URL
        if (!preg_match(
            '/^data:image\/(jpeg|png|webp);base64,/',
            $base64Image,
            $matches
        )) {
            throw ValidationException::withMessages([
                'cropped_avatar' => 'Format gambar tidak didukung.',
            ]);
        }

        // Ambil payload Base64
        $imageData = substr(
            $base64Image,
            strpos($base64Image, ',') + 1
        );

        // Decode Base64 secara ketat
        $decodedData = base64_decode($imageData, true);

        if ($decodedData === false) {
            throw ValidationException::withMessages([
                'cropped_avatar' => 'Data gambar tidak valid.',
            ]);
        }

        // Validasi ukuran maksimal 2 MB
        if (strlen($decodedData) > 2048 * 1024) {
            throw ValidationException::withMessages([
                'cropped_avatar' => 'Ukuran gambar maksimal 2 MB.',
            ]);
        }

        // Pastikan data benar-benar berupa gambar
        $imageInfo = @getimagesizefromstring($decodedData);

        if ($imageInfo === false) {
            throw ValidationException::withMessages([
                'cropped_avatar' => 'File gambar tidak valid.',
            ]);
        }

        // Pastikan tipe gambar sesuai dengan data URL
        $allowedMimeTypes = [
            'image/jpeg' => 'jpeg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];

        $mimeType = $imageInfo['mime'] ?? null;

        if (
            !isset($allowedMimeTypes[$mimeType]) ||
            $allowedMimeTypes[$mimeType] !== $matches[1]
        ) {
            throw ValidationException::withMessages([
                'cropped_avatar' => 'Format gambar tidak sesuai.',
            ]);
        }

        // Tentukan ekstensi
        $extension = $matches[1] === 'jpeg'
            ? 'jpg'
            : $matches[1];

        $fileName = 'avatars/' . Str::random(20) . '.' . $extension;

        // Simpan gambar
        $stored = Storage::disk('public')->put(
            $fileName,
            $decodedData
        );

        if (!$stored) {
            throw new \RuntimeException(
                'Gagal menyimpan file avatar.'
            );
        }

        return $fileName;
    }

    private function deleteAvatarFile(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}