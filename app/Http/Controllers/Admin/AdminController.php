<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | INDEX
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $query = User::query()
            ->where('role', 'admin');

        /*
        |--------------------------------------------------------------------------
        | SEARCH
        |--------------------------------------------------------------------------
        */

        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('cell_phone', 'like', "%{$search}%");

            });
        }


        /*
        |--------------------------------------------------------------------------
        | DATA
        |--------------------------------------------------------------------------
        */

        $admins = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();


        /*
        |--------------------------------------------------------------------------
        | STATISTICS
        |--------------------------------------------------------------------------
        */

        $totalAdmins = User::where(
            'role',
            'admin'
        )->count();


        $totalSuperAdmins = User::where(
            'role',
            'super_admin'
        )->count();


        return view(
            'admin.admins.index',
            compact(
                'admins',
                'totalAdmins',
                'totalSuperAdmins'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | CREATE
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        return view('admin.admins.create');
    }


    /*
    |--------------------------------------------------------------------------
    | STORE
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $validated = $request->validate([

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'cell_phone' => [
                'nullable',
                'string',
                'max:20',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],

        ]);


        DB::transaction(function () use ($validated) {

            User::create([

                'name' => $validated['name'],

                'email' => $validated['email'],

                'password' => Hash::make(
                    $validated['password']
                ),

                'cell_phone' =>
                    $validated['cell_phone']
                    ?? null,

                'role' => 'admin',

            ]);

        });


        return redirect()
            ->route('admin.admins.index')
            ->with(
                'success',
                'Akun Admin berhasil dibuat.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | EDIT
    |--------------------------------------------------------------------------
    */

    public function edit(User $admin)
    {
        /*
        |--------------------------------------------------------------------------
        | Pastikan user memang Admin
        |--------------------------------------------------------------------------
        */

        if ($admin->role !== 'admin') {

            abort(404);

        }


        return view(
            'admin.admins.edit',
            compact('admin')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        User $admin
    ) {

        /*
        |--------------------------------------------------------------------------
        | Pastikan user memang Admin
        |--------------------------------------------------------------------------
        */

        if ($admin->role !== 'admin') {

            abort(404);

        }


        $validated = $request->validate([

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email,' . $admin->id,
            ],

            'cell_phone' => [
                'nullable',
                'string',
                'max:20',
            ],

            'password' => [
                'nullable',
                'string',
                'min:8',
                'confirmed',
            ],

        ]);


        DB::transaction(function () use (
            $validated,
            $admin
        ) {

            $admin->update([

                'name' =>
                    $validated['name'],

                'email' =>
                    $validated['email'],

                'cell_phone' =>
                    $validated['cell_phone']
                    ?? null,

            ]);


            /*
            |--------------------------------------------------------------------------
            | Password hanya diubah jika diisi
            |--------------------------------------------------------------------------
            */

            if (!empty($validated['password'])) {

                $admin->update([

                    'password' => Hash::make(
                        $validated['password']
                    ),

                ]);

            }

        });


        return redirect()
            ->route('admin.admins.index')
            ->with(
                'success',
                'Data Admin berhasil diperbarui.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | RESET PASSWORD
    |--------------------------------------------------------------------------
    */

    public function resetPassword(User $admin)
    {
        /*
        |--------------------------------------------------------------------------
        | Pastikan target adalah Admin
        |--------------------------------------------------------------------------
        */

        if ($admin->role !== 'admin') {

            abort(404);

        }


        $password = Str::random(10);


        $admin->update([

            'password' => Hash::make(
                $password
            ),

        ]);


        return redirect()
            ->route('admin.admins.index')
            ->with(
                'success',
                "Password Admin berhasil direset. Password baru: {$password}"
            );
    }


    /*
    |--------------------------------------------------------------------------
    | DESTROY
    |--------------------------------------------------------------------------
    */

    public function destroy(User $admin)
    {
        /*
        |--------------------------------------------------------------------------
        | Pastikan target adalah Admin biasa
        |--------------------------------------------------------------------------
        |
        | Super Admin tidak dapat dihapus melalui halaman ini.
        |
        */

        if ($admin->role !== 'admin') {

            abort(404);

        }


        /*
        |--------------------------------------------------------------------------
        | Jangan hapus akun yang sedang login
        |--------------------------------------------------------------------------
        */

        if (
            auth()->check() &&
            auth()->id() === $admin->id
        ) {

            return redirect()
                ->route('admin.admins.index')
                ->with(
                    'error',
                    'Akun yang sedang digunakan tidak dapat dihapus.'
                );

        }


        $admin->delete();


        return redirect()
            ->route('admin.admins.index')
            ->with(
                'success',
                'Akun Admin berhasil dihapus.'
            );
    }
}