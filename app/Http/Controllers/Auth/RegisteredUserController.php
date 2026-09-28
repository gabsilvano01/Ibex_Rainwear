<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        /*
        |--------------------------------------------------------------------------
        | VALIDASI REGISTER
        |--------------------------------------------------------------------------
        */

        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                'unique:' . User::class,
            ],

            'phone' => [
                'nullable',
                'string',
                'max:30',
                'regex:/^[0-9+\-\s()]+$/',
            ],

            'password' => [
                'required',
                'confirmed',
                'min:8',
                'regex:/[A-Z]/',
                'regex:/[a-z]/',
                'regex:/[0-9]/',
                'regex:/[^A-Za-z0-9]/',
            ],
        ], [
            'name.required' => 'Nama wajib diisi.',

            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email tersebut sudah terdaftar.',

            'phone.regex' => 'Nomor HP hanya boleh berisi angka dan karakter + - ( ).',

            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.regex' => 'Password harus mengandung huruf besar, huruf kecil, angka, dan tanda baca/simbol.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        /*
        |--------------------------------------------------------------------------
        | CREATE USER + MEMBER
        |--------------------------------------------------------------------------
        |
        | User baru otomatis:
        |
        | role            = customer
        | membership      = member
        | status          = aktif
        | joined_date     = tanggal pendaftaran
        |
        */

        $user = DB::transaction(function () use ($request) {

            /*
            |--------------------------------------------------------------------------
            | CREATE USER
            |--------------------------------------------------------------------------
            */

            $user = User::create([
                'name' => $request->name,
                'email' => strtolower($request->email),
                'password' => Hash::make($request->password),

                // Semua pendaftaran website menjadi customer
                'role' => 'customer',

            ]);

            /*
            |--------------------------------------------------------------------------
            | CREATE MEMBER
            |--------------------------------------------------------------------------
            */

            Member::create([
                'user_id' => $user->id,

                // Ambil No. HP dari form register
                'phone' => $request->input('phone', ''),

                // Alamat diisi kemudian dari profile
                'address' => null,
                'city' => null,
                'province' => null,
                'postal_code' => null,

                // Member biasa langsung aktif
                'status' => 'aktif',

                // Default membership
                'membership_type' => 'member',

                // Tanggal bergabung
                'joined_date' => now()->toDateString(),
            ]);

            return $user;
        });

        /*
        |--------------------------------------------------------------------------
        | EVENT REGISTERED
        |--------------------------------------------------------------------------
        */

        event(new Registered($user));

        /*
        |--------------------------------------------------------------------------
        | LOGIN OTOMATIS
        |--------------------------------------------------------------------------
        */

        Auth::login($user);

        /*
        |--------------------------------------------------------------------------
        | REDIRECT
        |--------------------------------------------------------------------------
        */

        return redirect(
            route('dashboard', absolute: false)
        );
    }
}