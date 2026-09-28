<?php
// app/Http/Controllers/Admin/MemberController.php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Member;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class MemberController extends Controller
{
    public function index()
    {
        $members = User::with('member')
            ->where('role', 'customer')
            ->latest()
            ->get();
        
        return view('admin.members.index', compact('members'));
    }

    public function show(User $user)
    {
        $user->load(['member', 'orders']);
        return view('admin.members.show', compact('user'));
    }

    public function updateStatus(Request $request, Member $member)
    {
        $request->validate([
            'status' => 'required|in:aktif,nonaktif,suspend',
        ]);

        $member->update([
            'status' => $request->status,
        ]);

        return redirect()->back()
            ->with('success', 'Status member berhasil diupdate!');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('admin.members.index')
            ->with('success', 'Member berhasil dihapus!');
    }
}