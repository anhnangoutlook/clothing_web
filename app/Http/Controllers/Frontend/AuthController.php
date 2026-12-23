<?php

namespace App\Http\Controllers\Frontend;

use App\Exceptions\PhoneOtpDeliveryException;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\PhoneOtpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function login(): View
    {
        return view('frontend.auth.login');
    }

    public function authenticate(Request $request): RedirectResponse
    {
        $credentials = $request->validate(['login' => ['required', 'string'], 'password' => ['required', 'string']]);
        $field = filter_var($credentials['login'], FILTER_VALIDATE_EMAIL) ? 'email' : 'phone';
        if (! Auth::attempt([$field => $credentials['login'], 'password' => $credentials['password'], 'status' => 'active'], true)) {
            return back()->withErrors(['login' => 'These credentials do not match an active account.'])->onlyInput('login');
        }
        $request->session()->regenerate();

        $role = strtolower(trim((string) $request->user()->getAttribute('role')));

        return to_route(in_array($role, ['super_admin', 'admin'], true)
            ? 'admin.dashboard'
            : ($role === 'staff' ? 'admin.orders.index' : ($role === 'cashier' ? 'cashier.index' : 'home')))
            ->with('success', 'You are now signed in.');
    }

    public function register(): View
    {
        return view('frontend.auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:80'],
            'last_name' => ['required', 'string', 'max:80'],
            'phone' => ['required', 'string', 'max:30', 'unique:users,phone'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'country' => ['required', 'string', 'max:100'],
            'city' => ['required', 'string', 'max:100'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'privacy_consent' => ['accepted'],
        ]);
        $user = User::create([
            'name' => trim($validated['first_name'].' '.$validated['last_name']),
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'country' => $validated['country'],
            'city' => $validated['city'],
            'password' => Hash::make($validated['password']),
            'role' => 'customer',
            'status' => 'active',
            'privacy_consent_at' => now(),
        ]);
        Auth::login($user, true);
        $request->session()->regenerate();

        return to_route('home')->with('success', 'Welcome to Fashion.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('home')->with('success', 'You have been signed out.');
    }

    public function verifyOtp(Request $request, PhoneOtpService $phoneOtpService): View|RedirectResponse
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        if (! filled($user->phone)) {
            return to_route('profile.information')->with('error', 'Add a phone number before verifying it.');
        }

        if ($user->phone_verified_at !== null) {
            return to_route('profile.index');
        }

        try {
            $phoneOtpService->ensureCode($user);
        } catch (PhoneOtpDeliveryException $exception) {
            session()->flash('error', $exception->getMessage());
        }

        return view('frontend.auth.verify_otp', [
            'phone' => $user->phone,
            'demoOtp' => $phoneOtpService->demoCode($user),
            'resendAfter' => $phoneOtpService->secondsUntilResend($user),
        ]);
    }

    public function submitOtp(Request $request, PhoneOtpService $phoneOtpService): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        $code = $request->input('otp');

        if (! \is_string($code)
            || preg_match('/\A[0-9]{6}\z/', $code) !== 1
            || ! $phoneOtpService->verifyCode($user, $code)) {
            return back()->with('error', 'Invalid or expired verification code.');
        }

        $user->forceFill(['phone_verified_at' => now()])->save();

        return redirect()->intended(route('profile.index'))
            ->with('success', 'Phone number verified successfully.');
    }

    public function resendOtp(Request $request, PhoneOtpService $phoneOtpService): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        try {
            if (! $phoneOtpService->resendCode($user)) {
                return back()->with('error', 'Please wait before requesting another verification code.');
            }
        } catch (PhoneOtpDeliveryException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return back()->with('success', 'A new verification code has been sent.');
    }
}
