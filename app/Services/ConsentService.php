<?php

namespace App\Services;

use App\Models\ConsentPreference;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ConsentService
{
    public const PURPOSE_CHANNELS = [
        'analytics' => ['web', 'mobile'],
        'personalization' => ['web', 'mobile'],
        'notifications' => ['web', 'email', 'sms', 'push', 'mobile'],
        'location' => ['web', 'mobile'],
    ];

    public function deviceToken(Request $request): ?string
    {
        $cookieToken = $request->cookie('growth_device');
        if (is_string($cookieToken) && preg_match('/\A[a-f0-9]{64}\z/', $cookieToken) === 1) {
            return $cookieToken;
        }

        $headerToken = $request->header('X-Growth-Device');

        return is_string($headerToken) && preg_match('/\A[a-f0-9]{64}\z/', $headerToken) === 1
            ? $headerToken
            : null;
    }

    public function deviceSubjectId(Request $request): ?string
    {
        $token = $this->deviceToken($request);

        return $token === null ? null : hash('sha256', $token);
    }

    public function preferenceFor(
        Request $request,
        string $purpose,
        string $channel = 'web',
    ): ?ConsentPreference {
        $user = $request->user();
        if ($user instanceof User) {
            $accountPreference = $this->preference('account', (string) $user->getAuthIdentifier(), $purpose, $channel);
            if ($accountPreference !== null) {
                return $accountPreference;
            }
        }

        $deviceSubjectId = $this->deviceSubjectId($request);

        return $deviceSubjectId === null
            ? null
            : $this->preference('device', $deviceSubjectId, $purpose, $channel);
    }

    public function allows(Request $request, string $purpose, string $channel = 'web'): bool
    {
        $preference = $this->preferenceFor($request, $purpose, $channel);
        if ($preference !== null) {
            return $preference->granted;
        }

        if ($purpose === 'analytics' && $channel === 'web') {
            if ($request->user() instanceof User && $request->user()->analytics_consent) {
                return true;
            }

            return $request->session()->get('analytics_consent') === true;
        }

        return false;
    }

    public function allowsUser(User $user, string $purpose, string $channel = 'web'): bool
    {
        $preference = $this->preference('account', (string) $user->getAuthIdentifier(), $purpose, $channel);
        if ($preference !== null) {
            return $preference->granted;
        }

        return $purpose === 'analytics' && $channel === 'web' && $user->analytics_consent;
    }

    /**
     * @param  array<int, array{purpose: string, channel: string, granted: bool|int|string}>  $choices
     */
    public function save(
        Request $request,
        array $choices,
        string $scope = 'account',
    ): ?string {
        $subject = $scope === 'account' && $request->user() instanceof User
            ? ['type' => 'account', 'id' => (string) $request->user()->getAuthIdentifier()]
            : ['type' => 'device', 'id' => $this->deviceSubjectId($request)];
        $deviceToken = $this->deviceToken($request);

        if ($subject['type'] === 'device' && $deviceToken === null) {
            $deviceToken = bin2hex(random_bytes(32));
            $subject['id'] = hash('sha256', $deviceToken);
        }

        DB::transaction(function () use ($choices, $subject): void {
            foreach ($choices as $choice) {
                $this->storePreference(
                    $subject['type'],
                    $subject['id'],
                    $choice['purpose'],
                    $choice['channel'],
                    filter_var($choice['granted'], FILTER_VALIDATE_BOOL),
                );
            }
        });

        $analyticsDecision = collect($choices)->first(
            fn (array $choice): bool => $choice['purpose'] === 'analytics' && $choice['channel'] === 'web',
        );
        if ($subject['type'] === 'account' && $analyticsDecision !== null) {
            $request->user()->update([
                'analytics_consent' => filter_var($analyticsDecision['granted'], FILTER_VALIDATE_BOOL),
            ]);
        }

        if ($analyticsDecision !== null) {
            $request->session()->put(
                'analytics_consent',
                filter_var($analyticsDecision['granted'], FILTER_VALIDATE_BOOL),
            );
        }

        return $deviceToken;
    }

    public function hasDecision(Request $request, string $purpose, string $channel = 'web'): bool
    {
        if ($this->preferenceFor($request, $purpose, $channel) !== null) {
            return true;
        }

        return $purpose === 'analytics'
            && $channel === 'web'
            && ($request->session()->has('analytics_consent')
                || ($request->user() instanceof User && $request->user()->analytics_consent === true));
    }

    public function choicesFor(Request $request, string $scope = 'account'): Collection
    {
        $user = $request->user();
        $subjectType = $user instanceof User && $scope === 'account' ? 'account' : 'device';
        $subjectId = $subjectType === 'account'
            ? (string) $user->getAuthIdentifier()
            : $this->deviceSubjectId($request);

        if ($subjectId === null) {
            return collect();
        }

        return ConsentPreference::query()
            ->where('subject_type', $subjectType)
            ->where('subject_id', $subjectId)
            ->get()
            ->keyBy(fn (ConsentPreference $preference): string => $preference->purpose.'.'.$preference->channel);
    }

    public function mergeDevicePreferences(Request $request): int
    {
        $user = $request->user();
        if (! $user instanceof User) {
            return 0;
        }

        $deviceSubjectId = $this->deviceSubjectId($request);
        if ($deviceSubjectId === null) {
            return 0;
        }

        return DB::transaction(function () use ($deviceSubjectId, $user): int {
            $devicePreferences = ConsentPreference::query()
                ->where('subject_type', 'device')
                ->where('subject_id', $deviceSubjectId)
                ->get();
            $mergedCount = 0;

            foreach ($devicePreferences as $preference) {
                $exists = ConsentPreference::query()
                    ->where('subject_type', 'account')
                    ->where('subject_id', (string) $user->getAuthIdentifier())
                    ->where('purpose', $preference->purpose)
                    ->where('channel', $preference->channel)
                    ->exists();
                if ($exists) {
                    continue;
                }

                $this->storePreference(
                    'account',
                    (string) $user->getAuthIdentifier(),
                    $preference->purpose,
                    $preference->channel,
                    $preference->granted,
                );
                $mergedCount++;
            }

            $analyticsPreference = ConsentPreference::query()
                ->where('subject_type', 'account')
                ->where('subject_id', (string) $user->getAuthIdentifier())
                ->where('purpose', 'analytics')
                ->where('channel', 'web')
                ->first();
            if ($analyticsPreference !== null) {
                $user->update(['analytics_consent' => $analyticsPreference->granted]);
            }

            return $mergedCount;
        });
    }

    private function preference(
        string $subjectType,
        string $subjectId,
        string $purpose,
        string $channel,
    ): ?ConsentPreference {
        return ConsentPreference::query()
            ->where('subject_type', $subjectType)
            ->where('subject_id', $subjectId)
            ->where('purpose', $purpose)
            ->where('channel', $channel)
            ->first();
    }

    private function storePreference(
        string $subjectType,
        string $subjectId,
        string $purpose,
        string $channel,
        bool $granted,
    ): void {
        ConsentPreference::query()->updateOrCreate(
            [
                'subject_type' => $subjectType,
                'subject_id' => $subjectId,
                'purpose' => $purpose,
                'channel' => $channel,
            ],
            [
                'granted' => $granted,
                'policy_version' => '1',
                'consented_at' => $granted ? now() : null,
                'revoked_at' => $granted ? null : now(),
            ],
        );
    }
}
