<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $users = User::query()
            ->where('role', 'user')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalUsers = User::where('role', 'user')->count();

        $activeUsers = User::where('role', 'user')
            ->where('is_active', true)
            ->count();

        $inactiveUsers = User::where('role', 'user')
            ->where('is_active', false)
            ->count();

        return view('admin.dashboard', compact(
            'users',
            'totalUsers',
            'activeUsers',
            'inactiveUsers',
            'search'
        ));
    }

    public function toggleStatus(User $user)
    {
        if ($user->role === 'admin') {
            return back()->with(
                'error',
                'Admin accounts cannot be modified here.'
            );
        }

        $user->is_active = !$user->is_active;
        $user->save();

        return back()->with(
            'success',
            $user->is_active
                ? 'User account activated successfully.'
                : 'User account deactivated successfully.'
        );
    }
}

