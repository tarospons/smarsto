<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['identifier', 'password_hash', 'role', 'is_active'])]
#[Hidden(['password_hash'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_KASIR = 'KASIR';

    public const ROLE_MEMBER = 'MEMBER';

    /**
     * Get the name of the password attribute for authentication.
     */
    public function getAuthPasswordName(): string
    {
        return 'password_hash';
    }

    /**
     * Get the password for the user.
     */
    public function getAuthPassword(): string
    {
        return $this->password_hash;
    }

    /**
     * Users table does not store remember tokens.
     */
    public function getRememberTokenName(): string
    {
        return '';
    }

    /**
     * Get the member profile associated with this user.
     *
     * @return HasOne<Member, $this>
     */
    public function member(): HasOne
    {
        return $this->hasOne(Member::class);
    }

    /**
     * Get the orders processed by this cashier.
     *
     * @return HasMany<Order, $this>
     */
    public function cashierOrders(): HasMany
    {
        return $this->hasMany(Order::class, 'cashier_user_id');
    }

    /**
     * Get the cashier shifts belonging to this user.
     *
     * @return HasMany<CashierShift, $this>
     */
    public function shifts(): HasMany
    {
        return $this->hasMany(CashierShift::class, 'cashier_user_id');
    }

    /**
     * Determine whether this user has the KASIR role.
     */
    public function isCashier(): bool
    {
        return $this->role === self::ROLE_KASIR;
    }

    /**
     * Determine whether this user has the MEMBER role.
     */
    public function isMember(): bool
    {
        return $this->role === self::ROLE_MEMBER;
    }

    /**
     * Get the user's display name.
     */
    public function displayName(): string
    {
        if ($this->isMember() && $this->member !== null) {
            return $this->member->full_name;
        }

        return $this->identifier;
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
}
