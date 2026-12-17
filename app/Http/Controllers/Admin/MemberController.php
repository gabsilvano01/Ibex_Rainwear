<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    /**
     * Daftar pelanggan.
     */
    public function index()
    {
        $members = User::query()
            ->where('role', 'customer')
            ->with('member')
            ->latest()
            ->get();

        return view('admin.members.index', compact('members'));
    }

    /**
     * Detail pelanggan berdasarkan ID akun.
     */
    public function show($member)
{
    $user = User::query()->findOrFail($member);

    $user->loadMissing([
        'member',
        'orders',
        'memberships',
    ]);

    return view('admin.members.show', compact('user'));
}

    /**
     * Memperbarui status data Member.
     */
    public function updateStatus(Request $request, Member $member)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:aktif,nonaktif,suspend'],
        ]);

        $member->update([
            'status' => $validated['status'],
        ]);

        return redirect()->back()
            ->with('success', 'Status member berhasil diperbarui.');
    }

    /**
     * Menghapus akun pelanggan berdasarkan ID route {member}.
     */
    public function destroy($member)
    {
        $user = User::query()->findOrFail($member);
        $user->delete();

        return redirect()
            ->route('admin.members.index')
            ->with('success', 'Pelanggan berhasil dihapus.');
    }
}
