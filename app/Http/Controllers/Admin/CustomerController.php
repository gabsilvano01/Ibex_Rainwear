<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CustomerController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | CUSTOMER MANAGEMENT
    |--------------------------------------------------------------------------
    */


    /**
     * Menampilkan daftar customer.
     */
    public function index(Request $request): View
    {
        /*
        |--------------------------------------------------------------------------
        | QUERY CUSTOMER
        |--------------------------------------------------------------------------
        */

        $query = User::query()
            ->where('role', 'customer')
            ->with([
                'member',
                'activeMembership',
            ]);


        /*
        |--------------------------------------------------------------------------
        | SEARCH
        |--------------------------------------------------------------------------
        |
        | Cari berdasarkan:
        | - Nama
        | - Email
        | - Nomor HP users
        | - Nomor HP members
        |
        */

        if ($request->filled('search')) {

            $search = trim($request->search);

            $query->where(function ($q) use ($search) {

                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%')
                    ->orWhere('phone', 'like', '%' . $search . '%')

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

            if ($membership === 'member') {

                $query->where(function ($q) {

                    $q->whereHas('member', function ($memberQuery) {
                        $memberQuery->where('membership_type', 'member');
                    })

                    ->whereDoesntHave('memberships', function ($membershipQuery) {
                        $membershipQuery
                            ->whereIn('plan', ['premium', 'agent'])
                            ->where('status', 'active');
                    });

                });

            } elseif ($membership === 'premium') {

                $query->where(function ($q) {

                    $q->whereHas('member', function ($memberQuery) {
                        $memberQuery->where('membership_type', 'premium');
                    })

                    ->orWhereHas('memberships', function ($membershipQuery) {
                        $membershipQuery
                            ->where('plan', 'premium')
                            ->where('status', 'active');
                    });

                });

            } elseif ($membership === 'agent') {

                $query->where(function ($q) {

                    $q->where('role', 'agent')

                        ->orWhereHas('member', function ($memberQuery) {
                            $memberQuery->where('membership_type', 'agent');
                        })

                        ->orWhereHas('memberships', function ($membershipQuery) {
                            $membershipQuery
                                ->where('plan', 'agent')
                                ->where('status', 'active');
                        });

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

            if ($status === 'active') {

                $query->where(function ($q) {

                    $q->whereHas('member', function ($memberQuery) {
                        $memberQuery->where('status', 'aktif');
                    })

                    ->orWhereHas('memberships', function ($membershipQuery) {
                        $membershipQuery
                            ->where('status', 'active');
                    });

                });

            } elseif ($status === 'pending') {

                $query->whereHas('memberships', function ($membershipQuery) {
                    $membershipQuery->where('status', 'pending');
                });

            } elseif ($status === 'expired') {

                $query->where(function ($q) {

                    $q->whereHas('memberships', function ($membershipQuery) {
                        $membershipQuery->where('status', 'expired');
                    })

                    ->orWhereHas('memberships', function ($membershipQuery) {
                        $membershipQuery
                            ->where('expired_at', '<', now())
                            ->where('status', 'active');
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
        | STATISTIK CUSTOMER
        |--------------------------------------------------------------------------
        */

        $totalCustomers = User::where('role', 'customer')->count();


        /*
        |--------------------------------------------------------------------------
        | TOTAL MEMBER
        |--------------------------------------------------------------------------
        |
        | Customer biasa yang tidak mempunyai Premium/Agen aktif.
        |
        */

        $totalMembers = User::where('role', 'customer')
            ->where(function ($query) {

                $query->whereDoesntHave('memberships', function ($membershipQuery) {
                    $membershipQuery
                        ->whereIn('plan', ['premium', 'agent'])
                        ->where('status', 'active');
                });

            })
            ->count();


        /*
        |--------------------------------------------------------------------------
        | TOTAL PREMIUM
        |--------------------------------------------------------------------------
        */

        $totalPremium = User::where('role', 'customer')
            ->whereHas('memberships', function ($query) {
                $query
                    ->where('plan', 'premium')
                    ->where('status', 'active');
            })
            ->count();


        /*
        |--------------------------------------------------------------------------
        | TOTAL AGEN
        |--------------------------------------------------------------------------
        */

        $totalAgents = User::where(function ($query) {

                $query->where('role', 'agent')

                    ->orWhereHas('memberships', function ($membershipQuery) {
                        $membershipQuery
                            ->where('plan', 'agent')
                            ->where('status', 'active');
                    });

            })
            ->count();


        /*
        |--------------------------------------------------------------------------
        | RETURN VIEW
        |--------------------------------------------------------------------------
        */

        return view('admin.customers.index', compact(
            'customers',
            'totalCustomers',
            'totalMembers',
            'totalPremium',
            'totalAgents'
        ));
    }


    /**
     * Menampilkan detail customer.
     */
    public function show($id): View
    {
        $customer = User::where('role', 'customer')
            ->with([
                'member',
                'memberships' => function ($query) {
                    $query->latest();
                },
                'activeMembership',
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
     */
    public function create(): View
    {
        return view('admin.customers.create');
    }


    /**
     * Menyimpan customer baru.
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

            'membership_type' => [
                'nullable',
                Rule::in([
                    'member',
                    'premium',
                    'agent',
                ]),
            ],

            'is_verified' => [
                'nullable',
                'boolean',
            ],

            'is_free_shipping' => [
                'nullable',
                'boolean',
            ],

            'has_agen_discount' => [
                'nullable',
                'boolean',
            ],
        ]);


        DB::transaction(function () use ($request) {

            /*
            |--------------------------------------------------------------------------
            | CREATE USER
            |--------------------------------------------------------------------------
            */

            $phone = trim($request->input('phone', ''));

            $user = User::create([
                'name' => $request->name,
                'email' => strtolower($request->email),
                'password' => Hash::make($request->password),

                'role' => 'customer',

                'phone' => $phone,

                'is_verified' => $request->boolean('is_verified'),

                'is_free_shipping' => $request->boolean(
                    'is_free_shipping'
                ),

                'has_agen_discount' => $request->boolean(
                    'has_agen_discount'
                ),

                'registered_by_admin_at' => now(),
            ]);


            /*
            |--------------------------------------------------------------------------
            | CREATE MEMBER
            |--------------------------------------------------------------------------
            */

            $membershipType = $request->input(
                'membership_type',
                'member'
            );

            Member::create([
                'user_id' => $user->id,

                /*
                | Kolom phone di members wajib diisi
                */
                'phone' => $phone !== '' ? $phone : '-',

                'address' => null,
                'city' => null,
                'province' => null,
                'postal_code' => null,

                'status' => 'aktif',

                'membership_type' => $membershipType,

                'joined_date' => now()->toDateString(),
            ]);


            /*
            |--------------------------------------------------------------------------
            | JIKA PREMIUM
            |--------------------------------------------------------------------------
            */

            if ($membershipType === 'premium') {

                $startedAt = now();

                $user->memberships()->create([
                    'plan' => 'premium',

                    'price' => 10000,

                    'status' => 'active',

                    'payment_status' => 'paid',

                    'started_at' => $startedAt,

                    'expired_at' => $startedAt
                        ->copy()
                        ->addMonths(8),
                ]);
            }


            /*
            |--------------------------------------------------------------------------
            | JIKA AGEN
            |--------------------------------------------------------------------------
            */

            if ($membershipType === 'agent') {

                $user->memberships()->create([
                    'plan' => 'agent',

                    'price' => 10000000,

                    'status' => 'active',

                    'payment_status' => 'paid',

                    'started_at' => now(),

                    /*
                    | Agen lifetime
                    */
                    'expired_at' => null,
                ]);
            }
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
                'Customer berhasil ditambahkan!'
            );
    }


    /**
     * Menampilkan form edit customer.
     */
    public function edit($id): View
    {
        $customer = User::where('role', 'customer')
            ->with([
                'member',
                'activeMembership',
            ])
            ->findOrFail($id);


        return view(
            'admin.customers.edit',
            compact('customer')
        );
    }


    /**
     * Update customer.
     */
    public function update(
        Request $request,
        $id
    ): RedirectResponse {

        $customer = User::where('role', 'customer')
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

            'has_agen_discount' => [
                'nullable',
                'boolean',
            ],

            'is_verified' => [
                'nullable',
                'boolean',
            ],
        ]);


        DB::transaction(function () use ($request, $customer) {

            /*
            |--------------------------------------------------------------------------
            | UPDATE USER
            |--------------------------------------------------------------------------
            */

            $phone = trim($request->input('phone', ''));

            $customer->update([
                'name' => $request->name,
                'email' => strtolower($request->email),
                'phone' => $phone,

                'is_free_shipping' => $request->boolean(
                    'is_free_shipping'
                ),

                'has_agen_discount' => $request->boolean(
                    'has_agen_discount'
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
                    'phone' => $phone !== '' ? $phone : '-',
                ]);

            } else {

                Member::create([
                    'user_id' => $customer->id,
                    'phone' => $phone !== '' ? $phone : '-',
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
                'Customer berhasil diperbarui!'
            );
    }


    /**
     * Hapus customer.
     */
    public function destroy($id): RedirectResponse
    {
        $customer = User::where('role', 'customer')
            ->findOrFail($id);


        /*
        |--------------------------------------------------------------------------
        | HAPUS DALAM TRANSACTION
        |--------------------------------------------------------------------------
        */

        DB::transaction(function () use ($customer) {

            /*
            | Membership akan ikut terhapus karena
            | foreign key user_id menggunakan cascadeOnDelete().
            */

            if ($customer->member) {
                $customer->member->delete();
            }

            $customer->delete();
        });


        return redirect()
            ->route('admin.customers.index')
            ->with(
                'success',
                'Customer berhasil dihapus!'
            );
    }
}