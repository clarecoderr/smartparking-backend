<?php

namespace App\Http\Controllers\Authentication;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    
    public function index(Request $request)
    {
        $users = User::query()
            ->when($request->role, function ($q, $role) {
                return $q->where('role', $role);
            })
            ->when($request->search, function ($q, $s) {
                return $q->where(function($query) use ($s) {
                    $query->where('name', 'like', "%$s%")
                          ->orWhere('email', 'like', "%$s%")
                          ->orWhere('phone_number', 'like', "%$s%");
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json($users);
    }

    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone_number' => 'required|string|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|in:driver,attendant,admin,county_official',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone_number' => $validated['phone_number'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'is_active' => true,
        ]);

        return response()->json([
            'message' => 'User created successfully',
            'user' => $user
        ], 201);
    }

    
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'role' => 'sometimes|in:driver,attendant,admin,county_official',
            'is_active' => 'sometimes|boolean',
        ]);

        $user->update($validated);

        return response()->json([
            'message' => 'User updated successfully',
            'user' => $user
        ]);
    }

    
    public function destroy(User $user)
    {
       
        $user->update(['is_active' => false]);
        
        return response()->json([
            'message' => 'User deactivated successfully',
        ]);
    }
}