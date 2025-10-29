<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    public function index()
    {
        $users = User::latest()->paginate(20);
        return view('admin.users.index', compact('users'));
    }

    public function show(User $user)
    {
        $user->load(['orders', 'addresses']);
        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:customer,super_admin,catalogue_manager,ops,support,analyst',
        ]);

        $user->update($request->only('name', 'email', 'role', 'phone'));

        return back()->with('success', 'User updated successfully!');
    }

    public function block(User $user)
    {
        $user->update(['is_blocked' => true]);
        return back()->with('success', 'User blocked successfully!');
    }

    public function unblock(User $user)
    {
        $user->update(['is_blocked' => false]);
        return back()->with('success', 'User unblocked successfully!');
    }
}
