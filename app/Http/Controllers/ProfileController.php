<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    /**
     * Menampilkan halaman Dashboard & Profil member.
     */
    public function edit(Request $request)
    {
        return view('dashboard.member', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Menyimpan satu kolom profil/alamat secara otomatis.
     * Hanya kolom yang diizinkan yang dapat diperbarui.
     */
    public function autosave(Request $request)
    {
        $user = $request->user();

        $field = $request->input('field');
        $value = $request->input('value');

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'first_name' => ['nullable', 'string', 'max:100'],
            'last_name' => ['nullable', 'string', 'max:100'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'date_of_birth' => [
                'nullable',
                'date',
                'before_or_equal:today',
            ],
            'cell_phone' => ['nullable', 'string', 'max:30'],
            'shipping_recipient_name' => ['nullable', 'string', 'max:255'],
            'shipping_phone' => ['nullable', 'string', 'max:30'],
            'shipping_address' => ['nullable', 'string', 'max:2000'],
            'shipping_city' => ['nullable', 'string', 'max:120'],
            'shipping_province' => ['nullable', 'string', 'max:120'],
            'shipping_postal_code' => ['nullable', 'string', 'max:20'],
            'advertisement_agreement' => ['boolean'],
        ];

        if (!is_string($field) || !array_key_exists($field, $rules)) {
            return response()->json([
                'success' => false,
                'message' => 'Kolom yang diminta tidak diizinkan.',
            ], 422);
        }

        if ($field === 'advertisement_agreement') {
            $value = filter_var($value, FILTER_VALIDATE_BOOLEAN);
        } elseif ($value === '') {
            $value = null;
        }

        $validated = validator(
            [$field => $value],
            [$field => $rules[$field]]
        )->validate();

        // Update hanya field yang diminta, tanpa menyentuh kolom lain.
        $user->forceFill($validated)->save();

        return response()->json([
            'success' => true,
            'message' => 'Perubahan berhasil disimpan.',
        ]);
    }

    /**
     * Memperbarui informasi pribadi dan alamat pengiriman melalui form biasa.
     */
    public function update(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'first_name' => ['nullable', 'string', 'max:100'],
            'last_name' => ['nullable', 'string', 'max:100'],
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email,' . $user->id,
            ],
            'date_of_birth' => [
                'nullable',
                'date',
                'before_or_equal:today',
            ],
            'cell_phone' => ['nullable', 'string', 'max:30'],
            'shipping_recipient_name' => ['nullable', 'string', 'max:255'],
            'shipping_phone' => ['nullable', 'string', 'max:30'],
            'shipping_address' => ['nullable', 'string', 'max:2000'],
            'shipping_city' => ['nullable', 'string', 'max:120'],
            'shipping_province' => ['nullable', 'string', 'max:120'],
            'shipping_postal_code' => ['nullable', 'string', 'max:20'],
            'advertisement_agreement' => ['nullable', 'boolean'],
            'photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        $validated['advertisement_agreement'] =
            $request->boolean('advertisement_agreement');

        if ($request->hasFile('photo')) {
            if (
                $user->photo &&
                !str_starts_with($user->photo, 'http://') &&
                !str_starts_with($user->photo, 'https://')
            ) {
                Storage::disk('public')->delete($user->photo);
            }

            $validated['photo'] = $request->file('photo')
                ->store('profile-photos', 'public');
        }

        // Role, membership, total belanja, dan data agen tidak disentuh.
        $user->fill($validated);
        $user->save();

        return redirect()
            ->route('profile.edit')
            ->with('success', 'Profil berhasil diperbarui.');
    }

    /**
     * Memperbarui password pengguna.
     */
    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => [
                'required',
                'current_password',
            ],
            'password' => [
                'required',
                'confirmed',
                Password::min(8),
            ],
        ], [
            'current_password.current_password' =>
                'Password lama tidak sesuai.',
            'password.confirmed' =>
                'Konfirmasi password baru tidak cocok.',
            'password.min' =>
                'Password baru minimal 8 karakter.',
        ]);

        $user = $request->user();

        $user->password = $validated['password'];
        $user->password_changed_at = now();
        $user->save();

        return redirect()
            ->route('profile.edit')
            ->with('success', 'Password berhasil diperbarui.');
    }
}
