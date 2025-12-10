<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function users()
    {
        if (!Auth::user()->isAdmin()) abort(403);
        $users = User::all();
        return view('admin.users', compact('users'));
    }

    public function updateRole(Request $request, User $user)
    {
        if (!Auth::user()->isAdmin()) abort(403);

        $request->validate([
            'role' => 'required|in:admin,nastavnik,student'
        ]);

        $user->update(['role' => $request->role]);

        return back()->with('success', 'Uloga ažurirana.');
    }
}