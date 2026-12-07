<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function users()
    {
        $users = User::withCount('shipments')->orderBy('role')->orderBy('name')->get();
        return view('admin.users', compact('users'));
    }

    public function storeUser(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|in:admin,staff,customer',
            'company_name' => 'nullable|string|max:150',
            'password' => 'required|string|min:6',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'company_name' => $validated['company_name'],
            'password' => Hash::make($validated['password']),
        ]);

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'USER_CREATED',
            'entity_type' => User::class,
            'entity_id' => $user->id,
            'new_values' => ['email' => $user->email, 'role' => $user->role],
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return back()->with('success', "User {$user->name} ({$user->role}) berhasil ditambahkan.");
    }

    public function updateUserRole(Request $request, User $user)
    {
        $validated = $request->validate([
            'role' => 'required|in:admin,staff,customer',
        ]);

        if ($user->id === Auth::id() && $validated['role'] !== 'admin') {
            return back()->with('error', 'Anda tidak bisa menurunkan role akun sendiri yang sedang dipakai.');
        }

        $oldRole = $user->role;
        $user->update(['role' => $validated['role']]);

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'USER_ROLE_UPDATED',
            'entity_type' => User::class,
            'entity_id' => $user->id,
            'old_values' => ['role' => $oldRole],
            'new_values' => ['role' => $validated['role']],
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return back()->with('success', "Role {$user->name} diubah menjadi {$validated['role']}.");
    }

    public function master()
    {
        $carriers = Carrier::withCount('shipments')->orderBy('transport_mode')->get();
        $locations = Location::orderBy('type')->orderBy('name')->get();
        return view('admin.master', compact('carriers', 'locations'));
    }

    public function storeCarrier(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'code' => 'required|string|max:20|unique:carriers,code',
            'transport_mode' => 'required|in:SEA,AIR,LAND',
            'contact_email' => 'nullable|email',
        ]);

        Carrier::create(array_merge($validated, ['is_active' => true]));
        return back()->with('success', "Carrier {$validated['name']} berhasil ditambahkan.");
    }

    public function storeLocation(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:20|unique:locations,code',
            'name' => 'required|string|max:150',
            'type' => 'required|in:PORT,AIRPORT,WAREHOUSE',
            'city' => 'required|string|max:100',
            'country' => 'required|string|max:100',
            'country_code' => 'required|string|size:2',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);

        $validated['country_code'] = strtoupper($validated['country_code']);
        Location::create($validated);
        return back()->with('success', "Lokasi {$validated['name']} berhasil ditambahkan.");
    }
}
