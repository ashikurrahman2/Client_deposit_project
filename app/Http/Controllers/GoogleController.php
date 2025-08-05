<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class GoogleController extends Controller
{
    // Step 1: Redirect to Google
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    // Step 2: Handle Google callback
    public function handleGoogleCallback()
    {
        try {
            // Use stateless() to prevent state mismatch issues
            $googleUser = Socialite::driver('google')->stateless()->user();

            // Check if Google user info is received
            if (!$googleUser || !$googleUser->getEmail()) {
                return redirect('/login')->withErrors(['msg' => 'Failed to get user info from Google']);
            }

            // Check if user already exists
            $user = User::where('email', $googleUser->getEmail())->first();

            if (!$user) {
                $user = User::create([
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'google_id' => $googleUser->getId(),
                    'password' => bcrypt('dummy_password'), // password dummy, কারণ Google login এর জন্য দরকার হয় না
                ]);
            }

            // Log in the user
            Auth::login($user);

            // Debugging: Check if user is logged in
            if (!Auth::check()) {
                return redirect('/login')->withErrors(['msg' => 'Login failed - session not persisting']);
            }

            return redirect()->route('dashboard');
        } catch (\Exception $e) {
            return redirect('/login')->withErrors(['msg' => 'Google login failed: ' . $e->getMessage()]);
        }
    }
}
