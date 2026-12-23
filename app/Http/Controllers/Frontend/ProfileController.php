<?php

namespace App\Http\Controllers\Frontend;

use App\Exceptions\PhoneOtpDeliveryException;
use App\Http\Controllers\Controller;
use App\Services\PhoneOtpService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProfileController extends Controller
{
    private const PHONE_COUNTRY_CODES = [
        '+855' => '+855 KH',
        '+84' => '+84 VN',
        '+856' => '+856 LA',
        '+65' => '+65 SG',
        '+60' => '+60 MY',
        '+86' => '+86 CN',
        '+81' => '+81 JP',
        '+82' => '+82 KR',
        '+1' => '+1 US',
        '+44' => '+44 UK',
        '+61' => '+61 AU',
    ];

    private const PHONE_COUNTRY_FLAGS = [
        '+855' => 'kh',
        '+84' => 'vn',
        '+856' => 'la',
        '+65' => 'sg',
        '+60' => 'my',
        '+86' => 'cn',
        '+81' => 'jp',
        '+82' => 'kr',
        '+1' => 'us',
        '+44' => 'gb',
        '+61' => 'au',
    ];

    private const CAMBODIAN_PROVINCES = [
        'Banteay Meanchey',
        'Battambang',
        'Kampong Cham',
        'Kampong Chhnang',
        'Kampong Speu',
        'Kampong Thom',
        'Kampot',
        'Kandal',
        'Kep',
        'Koh Kong',
        'Kratie',
        'Mondulkiri',
        'Oddar Meanchey',
        'Pailin',
        'Phnom Penh',
        'Preah Sihanouk',
        'Preah Vihear',
        'Prey Veng',
        'Pursat',
        'Ratanakiri',
        'Siem Reap',
        'Stung Treng',
        'Svay Rieng',
        'Takeo',
        'Tboung Khmum',
    ];

    public function index(): View
    {
        $user = auth()->user();
        $reviewedProductIds = DB::table('reviews')
            ->where('user_id', $user->getAuthIdentifier())
            ->pluck('product_id')
            ->unique()
            ->all();

        $orderCounts = [
            'to_pay' => $user->orders()
                ->where(function ($query): void {
                    $query->where('status', 'pending')
                        ->orWhereIn('payment_status', ['pending', 'unpaid']);
                })
                ->count(),
            'to_ship' => $user->orders()
                ->whereIn('status', ['paid', 'preparing'])
                ->count(),
            'to_receive' => $user->orders()
                ->where('status', 'shipped')
                ->count(),
            'to_review' => $reviewedProductIds === []
                ? $user->orders()->where('status', 'completed')->whereHas('items')->count()
                : $user->orders()
                    ->where('status', 'completed')
                    ->whereHas('items', fn ($query) => $query->whereNotIn('product_id', $reviewedProductIds))
                    ->count(),
            'refunds' => $user->orders()
                ->where(function ($query): void {
                    $query->where('status', 'cancelled')
                        ->orWhere('status', 'refunded')
                        ->orWhere('payment_status', 'refunded')
                        ->orWhereHas('orderReturns')
                        ->orWhereHas('refundRequests');
                })
                ->count(),
        ];

        return view('frontend.profile.index', [
            'orders' => $user->orders()->latest()->take(5)->get(),
            'orderCounts' => $orderCounts,
        ]);
    }

    public function information(): View
    {
        $phoneDigits = preg_replace('/\D+/', '', (string) auth()->user()->phone) ?? '';
        $selectedCountryCode = '+855';
        $localPhoneNumber = $phoneDigits;

        foreach (array_keys(self::PHONE_COUNTRY_CODES) as $countryCode) {
            $prefix = substr($countryCode, 1);
            if (str_starts_with($phoneDigits, $prefix)) {
                $selectedCountryCode = $countryCode;
                $localPhoneNumber = substr($phoneDigits, strlen($prefix));
                break;
            }
        }

        return view('frontend.profile.information', [
            'countryCodes' => self::PHONE_COUNTRY_CODES,
            'countryFlags' => self::PHONE_COUNTRY_FLAGS,
            'selectedCountryCode' => old('country_code', $selectedCountryCode),
            'localPhoneNumber' => old('phone_number', ltrim($localPhoneNumber, '0')),
            'cambodianProvinces' => self::CAMBODIAN_PROVINCES,
        ]);
    }

    public function avatar(): StreamedResponse
    {
        $profileImage = auth()->user()->profile_image;

        abort_unless($profileImage && Storage::disk('public')->exists($profileImage), 404);

        return Storage::disk('public')->response($profileImage, headers: ['Cache-Control' => 'no-store']);
    }

    public function updateInformation(Request $request, PhoneOtpService $phoneOtpService): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'gender' => ['nullable', 'in:male,female,other'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'country_code' => ['required', 'in:+855,+84,+856,+65,+60,+86,+81,+82,+1,+44,+61'],
            'phone_number' => ['nullable', 'string', 'max:50', 'regex:/^[0-9 ]*$/'],
            'city' => [
                'nullable',
                'string',
                'max:100',
                Rule::in(array_values(array_unique([
                    ...self::CAMBODIAN_PROVINCES,
                    (string) $request->user()->city,
                ]))),
            ],
            'profile_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
        $localPhoneNumber = preg_replace('/\D+/', '', (string) ($validated['phone_number'] ?? '')) ?? '';
        $localPhoneNumber = ltrim($localPhoneNumber, '0');
        $request->merge([
            'phone' => $localPhoneNumber === '' ? null : $validated['country_code'].$localPhoneNumber,
        ]);
        $validated['phone'] = $request->validate([
            'phone' => ['nullable', 'string', 'max:30', 'unique:users,phone,'.auth()->id().',user_id'],
        ])['phone'];
        unset($validated['country_code'], $validated['phone_number']);

        $user = $request->user();
        $phoneChanged = $validated['phone'] !== $user->phone;

        if ($phoneChanged) {
            $phoneOtpService->clearForPhone($user, $user->phone);
        }

        if ($request->hasFile('profile_image')) {
            $validated['profile_image'] = $request->file('profile_image')->store('profiles', 'public');
        }
        $user->update($validated);

        if ($phoneChanged) {
            $user->forceFill(['phone_verified_at' => null])->save();

            if (filled($user->phone)) {
                try {
                    $phoneOtpService->ensureCode($user);
                } catch (PhoneOtpDeliveryException $exception) {
                    if ($request->expectsJson() || $request->ajax()) {
                        return response()->json(['message' => $exception->getMessage()], 503);
                    }

                    return back()->with('error', $exception->getMessage());
                }
            }
        }

        if ($request->expectsJson() || $request->ajax()) {
            $profileImage = $user->profile_image;
            $profileImageUrl = $profileImage
                ? (str_starts_with($profileImage, 'http') ? $profileImage : route('profile.avatar', ['v' => sha1($profileImage)]))
                : null;
            $redirectUrl = null;

            if ($phoneChanged && filled($user->phone)) {
                session()->flash('success', 'Phone number updated. A verification code has been sent.');
                $redirectUrl = route('otp.verify');
            }

            return response()->json([
                'success' => true,
                'message' => 'Account information saved.',
                'profile_image_url' => $profileImageUrl,
                'redirect_url' => $redirectUrl,
            ]);
        }

        if ($phoneChanged && filled($user->phone)) {
            return to_route('otp.verify')->with('success', 'Phone number updated. A verification code has been sent.');
        }

        return back()->with('success', 'Account information saved.');
    }

    public function settings(): View
    {
        return view('frontend.profile.settings');
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'language' => ['required', 'in:English,Khmer'],
            'offers_push' => ['nullable', 'boolean'],
            'offers_email' => ['nullable', 'boolean'],
            'offers_sms' => ['nullable', 'boolean'],
            'offers_whatsapp' => ['nullable', 'boolean'],
        ]);
        foreach (['offers_push', 'offers_email', 'offers_sms', 'offers_whatsapp'] as $setting) {
            $validated[$setting] = $request->boolean($setting);
        }
        auth()->user()->update(['settings' => $validated]);

        return back()->with('success', 'Preferences saved.');
    }
}
