<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        // Redirect berdasarkan role
        if ($user->role === 'agen') {
            return view('dashboard.agen');
        }
        
        return view('dashboard.member');
    }
}