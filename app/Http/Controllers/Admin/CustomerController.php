<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class CustomerController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | CUSTOMER MANAGEMENT
    |--------------------------------------------------------------------------
    |
    | Customer terdiri dari:
    |
    | 1. Member
    | 2. Premium
    |
    | Agent TIDAK dikelola di controller ini.
    | Agent mempunyai menu/controller sendiri.
    |
    */

    /**
     * Menampilkan daftar customer.
     *
     * Member:
     * - role = customer
     * - belum memiliki Premium aktif
     *
     * Premium:
     * - role = customer
     * - memiliki Premium aktif
     */
    public function index(Request $request): View
    {
        /*
        |--------------------------------------------------------------------------
        | BASE QUERY
        |--------------------------------------------------------------------------
        */

        $query = User::query()
            ->where('role', 'customer')
            ->with([
                'member',
                'memberships' => function ($query) {
                    $query->latest('id');
                },
            ]);

        /*
        |--------------------------------------------------------------------------
        | SEARCH
        |--------------------------------------------------------------------------
        */

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('first_name', 'like', '%' . $search . '%')
                    ->orWhere('last_name', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%')
                    ->orWhere('cell_phone', 'like', '%' . $search . '%')
                    ->orWhereHas('member', function ($memberQuery) use ($search) {
                        $memberQuery->where(
                            'phone',
                            'like',
                            '%' . $search . '%'
                        );
                    });
            });
        }

        /*
        |--------------------------------------------------------------------------
        | FILTER MEMBERSHIP
        |--------------------------------------------------------------------------
        */

        if ($request->filled('membership')) {
            $membership = $request->membership;

            /*
            |--------------------------------------------------------------------------
            | MEMBER
            |--------------------------------------------------------------------------
            |
            | Customer biasa yang belum mempunyai Premium aktif.
            |
            */

            if ($membership === 'member') {
                $query
                    ->where('role', 'customer')
                    ->whereDoesntHave('memberships', function ($membershipQuery) {
                        $this->applyActivePremiumFilter($membershipQuery);
                    });
            }

            /*
            |--------------------------------------------------------------------------
            | PREMIUM
            |--------------------------------------------------------------------------
            |
            | Member yang sudah upgrade menjadi Premium.
            |
            */

            if ($membership === 'premium') {
                $query
                    ->where('role', 'customer')
                    ->whereHas('memberships', function ($membershipQuery) {
                        $this->applyActivePremiumFilter($membershipQuery);
                    });
            }
        }

        /*
        |--------------------------------------------------------------------------
        | FILTER STATUS
        |--------------------------------------------------------------------------
        */

        if ($request->filled('status')) {
            $status = $request->status;

            /*
            |--------------------------------------------------------------------------
            | ACTIVE
            |--------------------------------------------------------------------------
            */

            if ($status === 'active') {
                $query->where(function ($q) {
                    $q->whereHas('member', function ($memberQuery) {
                        $memberQuery->where('status', 'aktif');
                    })
                    ->orWhereHas('memberships', function ($membershipQuery) {
                        $membershipQuery
                            ->where('status', 'active')
                            ->where('payment_status', 'paid')
                            ->where(function ($expiredQuery) {
                                $expiredQuery
                                    ->whereNull('expired_at')
                                    ->orWhere(
                                        'expired_at',
                                        '>',
                                        now()
                                    );
                            });
                    });
                });
            }

            /*
            |--------------------------------------------------------------------------
            | PENDING
            |--------------------------------------------------------------------------
            */

            elseif ($status === 'pending') {
                $query->whereHas('memberships', function ($membershipQuery) {
                    $membershipQuery->where('status', 'pending');
                });
            }

            /*
            |--------------------------------------------------------------------------
            | EXPIRED
            |--------------------------------------------------------------------------
            */

            elseif ($status === 'expired') {
                $query->whereHas('memberships', function ($membershipQuery) {
                    $membershipQuery->where(function ($q) {
                        $q->where('status', 'expired')
                            ->orWhere(function ($activeQuery) {
                                $activeQuery
                                    ->where('status', 'active')
                                    ->whereNotNull('expired_at')
                                    ->where(
                                        'expired_at',
                                        '<',
                                        now()
                                    );
                            });
                    });
                });
            }
        }

        /*
        |--------------------------------------------------------------------------
        | PAGINATION
        |--------------------------------------------------------------------------
        */

        $customers = $query
            ->latest('created_at')
            ->paginate(10)
            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | TOTAL CUSTOMER
        |--------------------------------------------------------------------------
        */

        $totalCustomers = User::where(
            'role',
            'customer'
        )->count();

        /*
        |--------------------------------------------------------------------------
        | TOTAL MEMBER
        |--------------------------------------------------------------------------
        |
        | Semua customer yang belum mempunyai Premium aktif.
        |
        */

        $totalMembers = User::where('role', 'customer')
            ->whereDoesntHave('memberships', function ($membershipQuery) {
                $this->applyActivePremiumFilter($membershipQuery);
            })
            ->count();

        /*
        |--------------------------------------------------------------------------
        | TOTAL PREMIUM
        |--------------------------------------------------------------------------
        |
        | Semua customer dengan Premium aktif.
        |
        */

        $totalPremium = User::where('role', 'customer')
            ->whereHas('memberships', function ($membershipQuery) {
                $this->applyActivePremiumFilter($membershipQuery);
            })
            ->count();

        /*
        |--------------------------------------------------------------------------
        | RETURN VIEW
        |--------------------------------------------------------------------------
        */

        return view(
            'admin.customers.index',
            compact(
                'customers',
                'totalCustomers',
                'totalMembers',
                'totalPremium'
            )
        );
    }

    /**
     * Filter membership Premium aktif.
     */
    private function applyActivePremiumFilter($query)
    {
        $query
            ->whereIn('plan', [
                'premium',
                'IBEX Premium',
            ])
            ->where('status', 'active')
            ->where('payment_status', 'paid')
            ->where(function ($expiredQuery) {
                $expiredQuery
                    ->whereNull('expired_at')
                    ->orWhere(
                        'expired_at',
                        '>',
                        now()
                    );
            });

        return $query;
    }

    /**
     * Menampilkan detail customer.
     */
    public function show($id): View
    {
        $customer = User::query()
            ->where('role', 'customer')
            ->with([
                'member',
                'memberships' => function ($query) {
                    $query->latest('id');
                },
                'orders' => function ($query) {
                    $query->latest();
                },
            ])
            ->findOrFail($id);

        return view(
            'admin.customers.show',
            compact('customer')
        );
    }

    /**
     * Menampilkan form tambah customer.
     *
     * Customer baru otomatis menjadi Member.
     */
    public function create(): View
    {
        return view('admin.customers.create');
    }

    /**
     * Menyimpan customer baru.
     *
     * Customer baru SELALU dimulai sebagai Member.
     *
     * Tidak ada pilihan Premium di halaman ini.
     * Premium hanya melalui proses upgrade.
     */
    public function store(Request $request): RedirectResponse
    {
        /*
        |--------------------------------------------------------------------------
        | VALIDASI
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
                'email',
                'max:255',
                'unique:users,email',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
            ],

            'phone' => [
                'nullable',
                'string',
                'max:30',
            ],

            'is_verified' => [
                'nullable',
                'boolean',
            ],

            'is_free_shipping' => [
                'nullable',
                'boolean',
            ],
        ]);

        DB::transaction(function () use ($request) {

            /*
            |--------------------------------------------------------------------------
            | PHONE
            |--------------------------------------------------------------------------
            |
            | users menggunakan kolom cell_phone.
            | members menggunakan kolom phone.
            |
            */

            $phone = trim(
                $request->input('phone', '')
            );

            /*
            |--------------------------------------------------------------------------
            | CREATE USER
            |--------------------------------------------------------------------------
            |
            | Customer baru selalu:
            |
            | role = customer
            |
            */

            $user = User::create([
                'name' => trim($request->name),

                'email' => strtolower(
                    trim($request->email)
                ),

                'password' => Hash::make(
                    $request->password
                ),

                'role' => 'customer',

                'cell_phone' => $phone !== ''
                    ? $phone
                    : null,

                'is_verified' => $request->boolean(
                    'is_verified'
                ),

                'is_free_shipping' => $request->boolean(
                    'is_free_shipping'
                ),

                'registered_by_admin_at' => now(),
            ]);

            /*
            |--------------------------------------------------------------------------
            | CREATE MEMBER
            |--------------------------------------------------------------------------
            |
            | Customer baru otomatis Member.
            |
            */

            Member::create([
                'user_id' => $user->id,

                'phone' => $phone !== ''
                    ? $phone
                    : '-',

                'address' => null,

                'city' => null,

                'province' => null,

                'postal_code' => null,

                'status' => 'aktif',

                'membership_type' => 'member',

                'joined_date' => now()->toDateString(),
            ]);
        });

        /*
        |--------------------------------------------------------------------------
        | REDIRECT
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('admin.customers.index')
            ->with(
                'success',
                'Customer berhasil ditambahkan sebagai Member.'
            );
    }

    /**
     * Menampilkan form edit customer.
     */
    public function edit($id): View
    {
        $customer = User::query()
            ->where('role', 'customer')
            ->with([
                'member',
                'memberships' => function ($query) {
                    $query->latest('id');
                },
            ])
            ->findOrFail($id);

        return view(
            'admin.customers.edit',
            compact('customer')
        );
    }

    /**
     * Update customer.
     *
     * Update customer tidak mengubah membership.
     */
    public function update(
        Request $request,
        $id
    ): RedirectResponse {
        $customer = User::query()
            ->where('role', 'customer')
            ->findOrFail($id);

        /*
        |--------------------------------------------------------------------------
        | VALIDASI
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
                'email',
                'max:255',
                'unique:users,email,' . $id,
            ],

            'phone' => [
                'nullable',
                'string',
                'max:30',
            ],

            'is_free_shipping' => [
                'nullable',
                'boolean',
            ],

            'is_verified' => [
                'nullable',
                'boolean',
            ],
        ]);

        DB::transaction(function () use (
            $request,
            $customer
        ) {

            /*
            |--------------------------------------------------------------------------
            | PHONE
            |--------------------------------------------------------------------------
            */

            $phone = trim(
                $request->input('phone', '')
            );

            /*
            |--------------------------------------------------------------------------
            | UPDATE USER
            |--------------------------------------------------------------------------
            */

            $customer->update([
                'name' => trim($request->name),

                'email' => strtolower(
                    trim($request->email)
                ),

                'cell_phone' => $phone !== ''
                    ? $phone
                    : null,

                'is_free_shipping' => $request->boolean(
                    'is_free_shipping'
                ),

                'is_verified' => $request->boolean(
                    'is_verified'
                ),
            ]);

            /*
            |--------------------------------------------------------------------------
            | UPDATE MEMBER
            |--------------------------------------------------------------------------
            */

            if ($customer->member) {

                $customer->member->update([
                    'phone' => $phone !== ''
                        ? $phone
                        : '-',
                ]);

            } else {

                /*
                |--------------------------------------------------------------------------
                | JIKA DATA MEMBER BELUM ADA
                |--------------------------------------------------------------------------
                */

                Member::create([
                    'user_id' => $customer->id,

                    'phone' => $phone !== ''
                        ? $phone
                        : '-',

                    'address' => null,

                    'city' => null,

                    'province' => null,

                    'postal_code' => null,

                    'status' => 'aktif',

                    'membership_type' => 'member',

                    'joined_date' => $customer->created_at
                        ? $customer->created_at->toDateString()
                        : now()->toDateString(),
                ]);
            }
        });

        return redirect()
            ->route('admin.customers.index')
            ->with(
                'success',
                'Customer berhasil diperbarui.'
            );
    }

    /**
     * Hapus customer.
     */
    public function destroy($id): RedirectResponse
    {
        $customer = User::query()
            ->where('role', 'customer')
            ->findOrFail($id);

        DB::transaction(function () use ($customer) {

            /*
            |--------------------------------------------------------------------------
            | HAPUS MEMBER
            |--------------------------------------------------------------------------
            */

            if ($customer->member) {
                $customer->member->delete();
            }

            /*
            |--------------------------------------------------------------------------
            | HAPUS USER
            |--------------------------------------------------------------------------
            |
            | Membership akan mengikuti foreign key database.
            |
            */

            $customer->delete();
        });

        return redirect()
            ->route('admin.customers.index')
            ->with(
                'success',
                'Customer berhasil dihapus.'
            );
    }
}