<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;
use RuntimeException;

class UserController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in(['admin', 'siswa'])],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::create($validated);

        return redirect()->route('users.index')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', Rule::in(['admin', 'siswa'])],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $password = $validated['password'] ?? null;
        unset($validated['password']);
        if ($password !== null) {
            $validated['password'] = $password;
        }

        $user->update($validated);

        return redirect()->route('users.index')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'Data pengguna berhasil dihapus.')
            ->with('toast_type', 'danger');
    }

    public function updateProfilePhoto(Request $request): RedirectResponse
    {
        $request->validateWithBag('profilePhoto', [
            'profile_photo' => ['required', File::image()->max(2048)],
        ], [
            'profile_photo.required' => 'Pilih foto profil terlebih dahulu.',
            'profile_photo.image' => 'Foto profil harus berupa gambar.',
            'profile_photo.max' => 'Ukuran foto profil maksimal 2 MB.',
        ]);

        $user = $request->user();

        if (! $user instanceof User) {
            abort(401);
        }

        $previousPhotoPath = $user->profile_photo_path;
        $photoPath = $request->file('profile_photo')->storePublicly('profile-photos', 'public');

        if ($photoPath === false) {
            throw new RuntimeException('Foto profil gagal disimpan.');
        }

        $user->profile_photo_path = $photoPath;
        $user->save();

        if ($previousPhotoPath !== null) {
            Storage::disk('public')->delete($previousPhotoPath);
        }

        return back()->with('success', 'Foto profil berhasil diperbarui.');
    }
}
