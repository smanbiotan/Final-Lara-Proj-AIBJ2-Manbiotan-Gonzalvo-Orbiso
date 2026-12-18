<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreStaffRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

/**
 * Admin-only Staff Account Management Controller.
 * Owned by Member 1 — Sherwin Alvin Manbiotan.
 */
class StaffController extends Controller
{
    public function index(): View
    {
        $users = User::orderBy('role', 'asc')
            ->orderBy('name', 'asc')
            ->paginate(10);

        return view('admin.staff.index', compact('users'));
    }

    public function store(StoreStaffRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $staff = new User([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);
        $staff->role = User::ROLE_STAFF;
        $staff->email_verified_at = now();
        $staff->save();

        return redirect()->route('admin.staff.index')
            ->with('success', "Staff account for {$staff->name} has been created.");
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($request->user()->id === $user->id) {
            return redirect()->route('admin.staff.index')
                ->with('error', 'You cannot delete your own active account.');
        }

        if ($user->isAdmin()) {
            return redirect()->route('admin.staff.index')
                ->with('error', 'Administrator accounts cannot be removed from Staff Management.');
        }

        $name = $user->name;
        $user->delete();

        return redirect()->route('admin.staff.index')
            ->with('success', "Staff account for {$name} has been deleted.");
    }
}
