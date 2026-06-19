<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user()->load('profile', 'verification');

        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'phone_number' => ['nullable', 'string', 'max:50'],
            'gender' => ['nullable', 'in:Male,Female,Other,Prefer not to say'],
            'dob' => ['nullable', 'date'],
            'address' => ['nullable', 'string', 'max:1000'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);

        $user->update(['name' => $data['name'], 'email' => $data['email']]);

        $profile = $user->profile()->firstOrCreate([]);
        $payload = [
            'phone_number' => $data['phone_number'] ?? null,
            'gender' => $data['gender'] ?? null,
            'dob' => $data['dob'] ?? null,
            'address' => $data['address'] ?? null,
        ];

        if ($request->hasFile('image')) {
            $payload['picture_url'] = '/storage/'.$request->file('image')->store('avatars', 'public');
        }

        $profile->update($payload);

        return back()->with('success', 'Your profile was updated.');
    }
}
