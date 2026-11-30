<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();

        if ($user->hasRole('petugas')) {
            return view('dashboard.petugas');
        }

        return view('dashboard.anggota');
    }
}
