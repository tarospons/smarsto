<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

#[Table('cashier_shifts', timestamps: false)]
#[Fillable([
    'cashier_user_id',
    'shift_name',
    'start_time',
    'end_time',
    'initial_cash',
    'total_cash_sales',
    'total_qris_sales',
    'actual_cash_end',
    'status',
])]
class CashierShift extends Model
{
    use HasFactory;

    public const STATUS_ACTIVE = 'ACTIVE';

    public const STATUS_CLOSED = 'CLOSED';

    /**
     * Automatically close all ACTIVE shifts whose scheduled end_time has passed.
     */
    public static function closeExpiredShifts(): int
    {
        return self::query()
            ->where('status', self::STATUS_ACTIVE)
            ->whereNotNull('end_time')
            ->where('end_time', '<=', now())
            ->update([
                'status' => self::STATUS_CLOSED,
            ]);
    }

    /**
     * Get all shifts that are currently open and actively serving right now.
     *
     * @return Collection<int, CashierShift>
     */
    public static function activeShiftsForResto(): Collection
    {
        self::closeExpiredShifts();

        return self::query()
            ->with('cashier')
            ->where('status', self::STATUS_ACTIVE)
            ->where('start_time', '<=', now())
            ->where(function ($query): void {
                $query->whereNull('end_time')
                    ->orWhere('end_time', '>', now());
            })
            ->orderByDesc('end_time')
            ->get();
    }

    /**
     * Determine whether the canteen/resto is currently open (at least one cashier shift is active).
     */
    public static function isRestoOpen(): bool
    {
        return self::activeShiftsForResto()->isNotEmpty();
    }

    /**
     * Get the latest closing time among all currently active cashier shifts.
     */
    public static function latestActiveEndTime(): ?Carbon
    {
        return self::activeShiftsForResto()
            ->pluck('end_time')
            ->filter()
            ->sortDesc()
            ->first();
    }

    /**
     * Get the currently serving active shift for a specific cashier user.
     */
    public static function activeForCashier(int $cashierUserId): ?self
    {
        self::closeExpiredShifts();

        return self::query()
            ->with('cashier')
            ->where('cashier_user_id', $cashierUserId)
            ->where('status', self::STATUS_ACTIVE)
            ->where('start_time', '<=', now())
            ->where(function ($query): void {
                $query->whereNull('end_time')
                    ->orWhere('end_time', '>', now());
            })
            ->latest('start_time')
            ->first();
    }

    /**
     * Get an active or upcoming (scheduled) shift for a specific cashier user.
     */
    public static function openOrScheduledForCashier(int $cashierUserId): ?self
    {
        self::closeExpiredShifts();

        return self::query()
            ->with('cashier')
            ->where('cashier_user_id', $cashierUserId)
            ->where('status', self::STATUS_ACTIVE)
            ->latest('start_time')
            ->first();
    }

    /**
     * Get the cashier user who owns this shift.
     *
     * @return BelongsTo<User, $this>
     */
    public function cashier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cashier_user_id');
    }

    /**
     * Determine whether the shift is currently open.
     */
    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE
            && ($this->end_time === null || $this->end_time->isFuture());
    }

    /**
     * Determine whether the shift is currently within its serving time window.
     */
    public function isServingNow(): bool
    {
        return $this->isActive() && $this->start_time !== null && $this->start_time->lte(now());
    }

    /**
     * Expected physical cash in drawer (initial cash + cash sales).
     *
     * @return Attribute<float, never>
     */
    protected function expectedCashEnd(): Attribute
    {
        return Attribute::get(fn (): float => (float) $this->initial_cash + (float) $this->total_cash_sales);
    }

    /**
     * Difference between actual physical cash and expected cash.
     *
     * @return Attribute<float|null, never>
     */
    protected function cashDiscrepancy(): Attribute
    {
        return Attribute::get(function (): ?float {
            if ($this->actual_cash_end === null) {
                return null;
            }

            return (float) $this->actual_cash_end - $this->expected_cash_end;
        });
    }

    /**
     * Total combined sales (Cash + QRIS).
     *
     * @return Attribute<float, never>
     */
    protected function totalSales(): Attribute
    {
        return Attribute::get(fn (): float => (float) $this->total_cash_sales + (float) $this->total_qris_sales);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'start_time' => 'datetime',
            'end_time' => 'datetime',
            'initial_cash' => 'decimal:2',
            'total_cash_sales' => 'decimal:2',
            'total_qris_sales' => 'decimal:2',
            'actual_cash_end' => 'decimal:2',
        ];
    }
}
