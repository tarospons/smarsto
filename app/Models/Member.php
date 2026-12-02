<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['user_id', 'member_type', 'identity_number', 'full_name', 'department_or_class'])]
class Member extends Model
{
    use HasFactory;

    public const TYPE_SISWA = 'SISWA';

    public const TYPE_GURU = 'GURU';

    public const TYPE_STAF = 'STAF';

    /**
     * Get the user account that owns this member profile.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the orders placed by this member.
     *
     * @return HasMany<Order, $this>
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
