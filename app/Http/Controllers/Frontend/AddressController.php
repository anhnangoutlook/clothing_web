<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserAddress;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AddressController extends Controller
{
    public const PROVINCES = [
        'Phnom Penh',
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

    public function index(Request $request): View
    {
        $user = $this->authenticatedUser($request);
        $addresses = $user->addresses()
            ->orderByDesc('is_default')
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->get();

        return view('frontend.profile.addresses', [
            'addresses' => $addresses,
            'addressData' => $addresses->map(static fn (UserAddress $address): array => [
                'id' => $address->getKey(),
                'label' => $address->label,
                'recipient_name' => $address->recipient_name,
                'phone' => $address->phone,
                'province_city' => $address->province_city,
                'district_khan' => $address->district_khan,
                'address_line' => $address->address_line,
                'latitude' => $address->latitude,
                'longitude' => $address->longitude,
                'is_default' => $address->is_default,
            ])->values(),
            'provinces' => self::PROVINCES,
        ]);
    }

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $user = $this->authenticatedUser($request);
        $validated = $request->validate($this->rules());

        DB::transaction(function () use ($request, $user, &$validated): void {
            User::query()->whereKey($user->getKey())->lockForUpdate()->firstOrFail();
            $validated['is_default'] = $request->boolean('is_default') || ! $user->addresses()->exists();

            if ($validated['is_default']) {
                $user->addresses()->update(['is_default' => false]);
            }

            $user->addresses()->create($validated);
        }, attempts: 3);

        return $this->respond($request, $user, 'Address saved.');
    }

    public function storeFromCheckout(Request $request): JsonResponse|RedirectResponse
    {
        $user = $this->authenticatedUser($request);
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:30'],
            'recipient_name' => ['required', 'string', 'max:160'],
            'phone' => ['required', 'string', 'max:30'],
            'address_line' => ['required', 'string', 'max:1000'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'is_default' => ['sometimes', 'boolean'],
        ]);
        $makeDefault = $request->boolean('is_default');

        $savedAddress = DB::transaction(function () use ($user, $validated, $makeDefault): UserAddress {
            User::query()->whereKey($user->getKey())->lockForUpdate()->firstOrFail();
            $isDefault = $makeDefault || ! $user->addresses()->exists();

            if ($isDefault) {
                $user->addresses()->update(['is_default' => false]);
            }

            return $user->addresses()->create([
                ...$validated,
                'province_city' => null,
                'district_khan' => null,
                'is_default' => $isDefault,
            ]);
        }, attempts: 3);

        return $this->respond($request, $user, 'Address saved.', $savedAddress);
    }

    public function update(Request $request, int $address): JsonResponse|RedirectResponse
    {
        $user = $this->authenticatedUser($request);
        $userAddress = $user->addresses()->findOrFail($address);
        $validated = $request->validate($this->rules());
        $makeDefault = $request->boolean('is_default');
        $wasDefault = $userAddress->is_default;

        DB::transaction(function () use ($user, $userAddress, $validated, $makeDefault, $wasDefault): void {
            User::query()->whereKey($user->getKey())->lockForUpdate()->firstOrFail();

            if ($makeDefault) {
                $user->addresses()->where('id', '!=', $userAddress->getKey())->update(['is_default' => false]);
            } elseif ($wasDefault) {
                $replacement = $user->addresses()
                    ->where('id', '!=', $userAddress->getKey())
                    ->orderByDesc('updated_at')
                    ->orderByDesc('id')
                    ->first();
                $replacement?->update(['is_default' => true]);
            }

            $userAddress->update([...$validated, 'is_default' => $makeDefault]);
        }, attempts: 3);

        return $this->respond($request, $user, 'Address updated.');
    }

    public function destroy(Request $request, int $address): JsonResponse|RedirectResponse
    {
        $user = $this->authenticatedUser($request);
        $userAddress = $user->addresses()->findOrFail($address);
        $wasDefault = $userAddress->is_default;

        DB::transaction(function () use ($user, $userAddress, $wasDefault): void {
            User::query()->whereKey($user->getKey())->lockForUpdate()->firstOrFail();
            $userAddress->delete();

            if ($wasDefault) {
                $replacement = $user->addresses()
                    ->orderByDesc('updated_at')
                    ->orderByDesc('id')
                    ->first();
                $replacement?->update(['is_default' => true]);
            }
        }, attempts: 3);

        return $this->respond($request, $user, 'Address deleted.');
    }

    public function setDefault(Request $request, int $address): JsonResponse|RedirectResponse
    {
        $user = $this->authenticatedUser($request);
        $userAddress = $user->addresses()->findOrFail($address);

        DB::transaction(function () use ($user, $userAddress): void {
            User::query()->whereKey($user->getKey())->lockForUpdate()->firstOrFail();
            $user->addresses()->where('id', '!=', $userAddress->getKey())->update(['is_default' => false]);
            $userAddress->update(['is_default' => true]);
        }, attempts: 3);

        return $this->respond($request, $user, 'Default delivery address updated.');
    }

    private function authenticatedUser(Request $request): User
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        return $user;
    }

    private function rules(): array
    {
        return [
            'label' => ['required', 'string', 'max:30'],
            'recipient_name' => ['required', 'string', 'max:160'],
            'phone' => ['required', 'string', 'max:30'],
            'province_city' => ['required', 'string', Rule::in(self::PROVINCES)],
            'district_khan' => ['nullable', 'string', 'max:120'],
            'address_line' => ['required', 'string', 'max:1000'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'is_default' => ['sometimes', 'boolean'],
        ];
    }

    private function respond(Request $request, User $user, string $message, ?UserAddress $savedAddress = null): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson() || $request->ajax()) {
            $addresses = $user->addresses()
                ->orderByDesc('is_default')
                ->orderByDesc('updated_at')
                ->orderByDesc('id')
                ->get()
                ->map(static fn (UserAddress $address): array => [
                    'id' => $address->getKey(),
                    'label' => $address->label,
                    'recipient_name' => $address->recipient_name,
                    'phone' => $address->phone,
                    'province_city' => $address->province_city,
                    'district_khan' => $address->district_khan,
                    'address_line' => $address->address_line,
                    'latitude' => $address->latitude,
                    'longitude' => $address->longitude,
                    'is_default' => $address->is_default,
                ])
                ->values();

            return response()->json([
                'success' => true,
                'message' => $message,
                'addresses' => $addresses,
                ...($savedAddress === null ? [] : ['saved_address_id' => $savedAddress->getKey()]),
            ]);
        }

        return to_route('profile.addresses.index')->with('success', $message);
    }
}
