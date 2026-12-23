<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;

#[Fillable(['name', 'email', 'password', 'role', 'phone', 'gender', 'date_of_birth', 'profile_image', 'status', 'settings', 'country', 'city', 'privacy_consent_at', 'analytics_consent', 'wallet_balance', 'google_id', 'avatar', 'email_verified_at'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $primaryKey = 'user_id';

    public function isStorefrontViewOnly(): bool
    {
        return in_array(strtolower(trim((string) $this->getAttribute('role'))), ['admin', 'staff', 'cashier'], true);
    }

    public function storefrontViewOnlyRole(): ?string
    {
        if (! $this->isStorefrontViewOnly()) {
            return null;
        }

        return ucfirst(strtolower(trim((string) $this->getAttribute('role'))));
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'phone_verified_at' => 'datetime',
            'date_of_birth' => 'date',
            'password' => 'hashed',
            'settings' => 'array',
            'privacy_consent_at' => 'datetime',
            'analytics_consent' => 'boolean',
            'wallet_balance' => 'decimal:2',
        ];
    }

    public function getIdAttribute(): ?int
    {
        return $this->getKey();
    }

    public function getNameAttribute(?string $value): ?string
    {
        return $value ?? trim(($this->attributes['first_name'] ?? '').' '.($this->attributes['last_name'] ?? ''));
    }

    public function setNameAttribute(?string $value): void
    {
        $this->attributes['name'] = $value;
        [$firstName, $lastName] = array_pad(preg_split('/\s+/', trim((string) $value), 2) ?: [], 2, '');
        $this->attributes['first_name'] = $firstName;
        $this->attributes['last_name'] = $lastName;
    }

    public function setPasswordAttribute(?string $value): void
    {
        if ($value === null) {
            return;
        }

        $hashedPassword = password_get_info($value)['algo'] !== null ? $value : Hash::make($value);
        $this->attributes['password'] = $hashedPassword;
        $this->attributes['password_hash'] = $hashedPassword;
    }

    public function getPhoneAttribute(?string $value): ?string
    {
        return $value ?? $this->attributes['phone_number'] ?? null;
    }

    public function setPhoneAttribute(?string $value): void
    {
        $this->attributes['phone'] = $value;
        $this->attributes['phone_number'] = $value;
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'user_id', 'user_id');
    }

    public function addresses(): HasMany
    {
        return $this->hasMany(UserAddress::class, 'user_id', 'user_id');
    }

    public function follows(): HasMany
    {
        return $this->hasMany(UserFollow::class, 'user_id', 'user_id');
    }

    public function productViews(): HasMany
    {
        return $this->hasMany(ProductView::class, 'user_id', 'user_id');
    }

    public function walletTransactions(): HasMany
    {
        return $this->hasMany(WalletTransaction::class, 'user_id', 'user_id');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'user_id', 'user_id');
    }

    public function orderReturns(): HasMany
    {
        return $this->hasMany(OrderReturn::class, 'user_id', 'user_id');
    }

    public function refundRequests(): HasMany
    {
        return $this->hasMany(RefundRequest::class, 'user_id', 'user_id');
    }

    public function customClothingRequests(): HasMany
    {
        return $this->hasMany(CustomClothingRequest::class, 'user_id', 'user_id');
    }

    public function tailoringBids(): HasMany
    {
        return $this->hasMany(TailoringBid::class, 'user_id', 'user_id');
    }

    public function creatorProfile(): HasOne
    {
        return $this->hasOne(CreatorProfile::class, 'user_id', 'user_id');
    }

    public function consentPreferences(): HasMany
    {
        return $this->hasMany(ConsentPreference::class, 'subject_id', 'user_id')
            ->where('subject_type', 'account');
    }

    public function creatorFollows(): HasMany
    {
        return $this->hasMany(CreatorFollow::class, 'user_id', 'user_id');
    }
}
