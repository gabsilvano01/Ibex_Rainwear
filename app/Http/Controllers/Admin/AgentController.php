<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agent;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class AgentController extends Controller
{
    /**
     * Menampilkan daftar agen, dengan pencarian dan filter status.
     */
    public function index(Request $request)
    {
        $query = Agent::with('user');

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));

            $query->where(function ($q) use ($search) {
                $q->where('agent_code', 'like', "%{$search}%")
                    ->orWhere('store_name', 'like', "%{$search}%")
                    ->orWhere('store_address', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");

                        // Kolom users.phone tidak tersedia pada database saat ini.
                        // Tambahkan pencarian telepon hanya jika kolom tersebut ada.
                        if (Schema::hasColumn('users', 'phone')) {
                            $userQuery->orWhere('phone', 'like', "%{$search}%");
                        }
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $agents = $query->latest()->paginate(10)->withQueryString();

        $totalAgents = Agent::count();
        $activeAgents = Agent::where('status', true)->count();
        $inactiveAgents = Agent::where('status', false)->count();

        return view('admin.agents.index', compact(
            'agents',
            'totalAgents',
            'activeAgents',
            'inactiveAgents'
        ));
    }

    /** Menampilkan formulir tambah agen. */
    public function create()
    {
        return view('admin.agents.create');
    }

    /** Menyimpan akun pengguna dan data agen dalam satu transaksi. */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'store_name' => ['required', 'string', 'max:255'],
            'store_address' => ['nullable', 'string'],
            'status' => ['required', 'boolean'],
        ]);

        DB::transaction(function () use ($validated) {
            $userData = [
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'agent',
            ];

            // Jangan mengirim kolom phone ke query jika kolomnya tidak tersedia.
            if (Schema::hasColumn('users', 'phone')) {
                $userData['phone'] = $validated['phone'] ?? null;
            }

            $user = User::create($userData);

            Agent::create([
                'user_id' => $user->id,
                'member_id' => null,
                'agent_code' => $this->generateAgentCode(),
                'store_name' => $validated['store_name'],
                'store_address' => $validated['store_address'] ?? null,
                'status' => $validated['status'],
                'registered_date' => now(),
            ]);
        });

        return redirect()
            ->route('admin.agents.index')
            ->with('success', 'Akun Agen berhasil dibuat.');
    }

    /** Menampilkan detail agen. */
    public function show(Agent $agent)
    {
        $agent->load('user');

        return view('admin.agents.show', compact('agent'));
    }

    /** Menampilkan formulir edit agen. */
    public function edit(Agent $agent)
    {
        $agent->load('user');

        return view('admin.agents.edit', compact('agent'));
    }

    /** Memperbarui akun pengguna dan data agen. */
    public function update(Request $request, Agent $agent)
    {
        $agent->load('user');

        if (!$agent->user) {
            return redirect()
                ->route('admin.agents.index')
                ->with('error', 'User Agen tidak ditemukan.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $agent->user_id],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'store_name' => ['required', 'string', 'max:255'],
            'store_address' => ['nullable', 'string'],
            'status' => ['required', 'boolean'],
        ]);

        DB::transaction(function () use ($validated, $agent) {
            $userData = [
                'name' => $validated['name'],
                'email' => $validated['email'],
            ];

            if (Schema::hasColumn('users', 'phone')) {
                $userData['phone'] = $validated['phone'] ?? null;
            }

            $agent->user->update($userData);

            if (!empty($validated['password'])) {
                $agent->user->update([
                    'password' => Hash::make($validated['password']),
                ]);
            }

            $agent->update([
                'store_name' => $validated['store_name'],
                'store_address' => $validated['store_address'] ?? null,
                'status' => $validated['status'],
            ]);
        });

        return redirect()
            ->route('admin.agents.index')
            ->with('success', 'Data Agen berhasil diperbarui.');
    }

    /** Menghapus data agen dan akun pengguna terkait. */
    public function destroy(Agent $agent)
    {
        DB::transaction(function () use ($agent) {
            $agent->load('user');
            $user = $agent->user;

            $agent->delete();

            if ($user) {
                $user->delete();
            }
        });

        return redirect()
            ->route('admin.agents.index')
            ->with('success', 'Akun Agen berhasil dihapus.');
    }

    /** Mereset password agen dan menampilkan password baru melalui flash message. */
    public function resetPassword(Agent $agent)
    {
        $agent->load('user');

        if (!$agent->user) {
            return redirect()
                ->route('admin.agents.index')
                ->with('error', 'User Agen tidak ditemukan.');
        }

        $password = Str::random(10);

        $agent->user->update([
            'password' => Hash::make($password),
        ]);

        return redirect()
            ->route('admin.agents.index')
            ->with('success', "Password Agen berhasil direset. Password baru: {$password}");
    }

    /** Membuat kode agen unik. */
    private function generateAgentCode(): string
    {
        do {
            $code = 'AG-' . strtoupper(Str::random(6));
        } while (Agent::where('agent_code', $code)->exists());

        return $code;
    }
}
