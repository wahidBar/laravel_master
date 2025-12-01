<?php

namespace App\Http\Controllers\Web\Admin;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class UserManagementController extends Controller
{
    public function create()
    {
        // Show user creation form
        return view('admin.user.create');
    }
    public function store(Request $request)
    {
        // Validate and create a new user
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'nullable|string|max:15',
            'address' => 'nullable|string|max:255',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:M,F',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'is_active' => 'boolean', // Uncomment if you want to use is_active
            // 'is_active' => 'required|boolean', // Uncomment if you want to enforce is_active
        ]);

        $user = User::create($validated + [
            'password' => bcrypt($request->password),
        ]);

        $image = $request->file('profile_photo');
        if ($image) {
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/profile_photos'), $imageName);
            $user->profile_photo = 'uploads/profile_photos/' . $imageName;
            $user->save();
        }
        // Assign default role if needed
        // $user->roles()->attach(Role::where('name', 'user')->first());
        return redirect()->route('admin.users.index')->with('success', 'User created successfully.');
    }
    public function index()
    {
        // List all users with their roles
        if (!Auth::user()->hasRole('admin')) {
            return redirect()->route('admin.dashboard')->with('error', 'Unauthorized access.');
        }
        $users = User::with('roles')
            ->orderBy('created_at', 'desc')
            ->paginate(10); // Paginate results if needed
        // Paginate results if needed
        return view('admin.user.index', compact('users'));
    }
    public function show(User $user)
    {
        // Show user details
        return view('admin.user.show', compact('user'));
    }

    public function edit(User $user)
    {
        // Show user edit form
        return view('admin.user.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        // Validate and update user details
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:15',
            'address' => 'nullable|string|max:255',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:M,F',
            'is_active' => 'boolean',
        ]);
        $user->update($validated);
        return redirect()->route('admin.users.index')->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        // Delete user
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully.');
    }

    // Other methods...
}
