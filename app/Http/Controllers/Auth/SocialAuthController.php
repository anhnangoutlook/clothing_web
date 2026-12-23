<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ShoppingCart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class SocialAuthController extends Controller
{
    public function redirectToGoogle(): RedirectResponse
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback(Request $request, ShoppingCart $shoppingCart): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (Throwable) {
            return to_route('login')->with('error', 'Google sign-in failed. Please try again.');
        }

        $email = $googleUser->getEmail();
        $googleId = $googleUser->getId();
        $avatar = $googleUser->getAvatar();

        if (! $email || ! $googleId) {
            return to_route('login')->with('error', 'Google sign-in failed. Please try again.');
        }

        $user = User::query()
            ->where('google_id', $googleId)
            ->orWhere('email', $email)
            ->first();

        if (! $user) {
            $name = trim((string) $googleUser->getName());
            if ($name === '') {
                $name = Str::before($email, '@');
            }

            $user = User::create([
                'name' => $name,
                'email' => $email,
                'google_id' => $googleId,
                'avatar' => $avatar,
                'email_verified_at' => now(),
                'password' => Hash::make(Str::random(64)),
                'role' => 'customer',
                'status' => 'active',
            ]);
        } else {
            $attributes = ['google_id' => $googleId];
            if (! $user->getAttribute('avatar') && $avatar) {
                $attributes['avatar'] = $avatar;
            }

            $user->update($attributes);
        }

        Auth::login($user, true);
        $request->session()->regenerate();
        $shoppingCart->syncWithDatabase();

        $role = strtolower(trim((string) $user->getAttribute('role')));

        return to_route(in_array($role, ['super_admin', 'admin'], true)
            ? 'admin.dashboard'
            : ($role === 'staff' ? 'admin.orders.index' : ($role === 'cashier' ? 'cashier.index' : 'home')))
            ->with('success', 'Signed in with Google successfully.');
    }
}
