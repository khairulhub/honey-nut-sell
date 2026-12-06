<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('admin.profile.edit', ['user' => auth()->user()]);
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name'     => 'required|string|max:120',
            'phone'    => 'required|string|max:20|unique:users,phone,' . $user->id,
            'email'    => 'nullable|email|max:120',
            'address'  => 'nullable|string|max:500',
            'city'     => 'nullable|string|max:60',
            'district' => 'nullable|string|max:60',
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        $updateData = [
            'name'     => $validated['name'],
            'phone'    => $validated['phone'],
            'email'    => $validated['email'] ?? null,
            'address'  => $validated['address'] ?? null,
            'city'     => $validated['city'] ?? null,
            'district' => $validated['district'] ?? null,
        ];

        if (!empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $user->update($updateData);

        return redirect()->route('admin.profile.edit')
            ->with('success', 'Profile updated successfully.');
    }
}
