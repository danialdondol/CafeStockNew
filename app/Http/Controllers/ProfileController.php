<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    // Show the form with my own name and email filled in
    public function edit()
    {
        return view('profile.edit', ['user' => auth()->user()]);
    }

    // Check the details form and save my new name and email
    public function update(Request $request)
    {
        $user = auth()->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required', 'email', 'max:255',
                // Ignore my own row, otherwise saving my email unchanged looks like a duplicate
                Rule::unique('users', 'email')->ignore($user->id),
            ],
        ], [
            'name.required' => 'Enter your name.',
            'email.required' => 'Enter your email address.',
            'email.email' => 'That does not look like an email address.',
            'email.unique' => 'That email is already used by another account.',
        ]);

        $user->update($data);

        return back()->with('success', 'Your details have been updated.');
    }

    // Check the password form and replace my password with the new one
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'current_password.required' => 'Enter your current password.',
            'password.required' => 'Enter a new password.',
            'password.confirmed' => 'The two new passwords do not match.',
            'password.min' => 'The new password needs at least 8 characters.',
        ]);

        // The current password must match the one in the database before anything changes
        if (! Hash::check($request->current_password, auth()->user()->password)) {
            return back()->withErrors([
                'current_password' => 'That is not your current password.',
            ]);
        }

        // Hash::make() stores the password as a hash - never save the typed text
        auth()->user()->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Your password has been changed.');
    }
}
