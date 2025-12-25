<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Role;

class UserController extends Controller
{
    // User Profile (own profile)
    public function show()
    {
        return view('profile.show', ['user' => Auth::user()]);
    }

    // Change Password (User - own password)
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ]);

        if (!Hash::check($request->current_password, Auth::user()->password)) {
            return back()->withErrors(['current_password' => 'Current password does not match.']);
        }

        Auth::user()->update(['password' => Hash::make($request->new_password)]);

        return back()->with('status', 'Password changed successfully.');
    }

    // Admin: List Users
    public function index()
    {
        $this->authorize('viewAny', User::class);

        $users = User::with('role')->get();
        return view('admin.users.index', compact('users'));
    }

    // Admin: View Any User Profile
    public function viewProfile(User $user)
    {
        $this->authorize('view', $user);

        return view('admin.users.view', compact('user'));
    }

    // Admin: Edit User Form
    public function edit(User $user)
    {
        $this->authorize('update', $user);

        $roles = Role::all();
        return view('admin.users.edit', compact('user', 'roles'));
    }

    // Admin: Update User
    public function update(Request $request, User $user)
    {
        $this->authorize('update', $user);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role_id' => 'nullable|exists:roles,id',
            'is_admin' => 'boolean',
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'role_id' => $request->role_id,
            'is_admin' => $request->has('is_admin'),
        ]);

        return redirect()->route('admin.users.index')->with('status', 'User updated successfully.');
    }

    // Admin: Delete User
    public function destroy(User $user)
    {
        $this->authorize('delete', $user);

        if ($user->id === Auth::id()) {
            return back()->withErrors(['error' => 'You cannot delete your own account.']);
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('status', 'User deleted successfully.');
    }

    // Admin: Change Password Form
    public function editPassword(User $user)
    {
        $this->authorize('changePassword', $user);

        return view('admin.users.change-password', compact('user'));
    }

    // Admin: Update Password (no old password required)
    public function updatePassword(Request $request, User $user)
    {
        $this->authorize('changePassword', $user);

        $request->validate([
            'password' => 'required|min:8|confirmed',
        ]);

        $user->update(['password' => Hash::make($request->password)]);

        return redirect()->route('admin.users.index')->with('status', 'Password changed successfully.');
    }
}
