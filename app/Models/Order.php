<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'order_number',
    'queue_number',
    'order_source',
    'customer_type',
    'member_id',
    'cashier_user_id',
    'pickup_time',
    'fulfillment_status',
    'total_amount',
    'notes',
])]
class Order extends Model
{
    use HasFactory;

    public const SOURCE_APP = 'APP';

    public const SOURCE_POS = 'POS';

    public const CUSTOMER_MEMBER = 'MEMBER';

    public const CUSTOMER_WALK_IN = 'WALK_IN';

    public const PICKUP_ISTIRAHAT_1 = 'ISTIRAHAT_1';

    public const PICKUP_ISTIRAHAT_2 = 'ISTIRAHAT_2';

    public const STATUS_MENUNGGU_PEMBAYARAN = 'MENUNGGU_PEMBAYARAN';

    public const STATUS_MENUNGGU_ANTREAN = 'MENUNGGU_ANTREAN';

    public const STATUS_SEDANG_DISIAPKAN = 'SEDANG_DISIAPKAN';

    public const STATUS_SIAP_DIAMBIL = 'SIAP_DIAMBIL';

    public const STATUS_SELESAI = 'SELESAI';

    public const STATUS_DIBATALKAN = 'DIBATALKAN';

    /**
     * Active fulfillment statuses shown in Pesanan Saya & Kitchen.
     *
     * @var list<string>
     */
    public const ACTIVE_STATUSES = [
        self::STATUS_MENUNGGU_PEMBAYARAN,
        self::STATUS_MENUNGGU_ANTREAN,
        self::STATUS_SEDANG_DISIAPKAN,
        self::STATUS_SIAP_DIAMBIL,
    ];

    /**
     * Get the member who placed this order.
     *
     * @return BelongsTo<Member, $this>
     */
    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    /**
     * Get the cashier user who handled this order.
     *
     * @return BelongsTo<User, $this>
     */
    public function cashier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cashier_user_id');
    }

    /**
     * Get the line items in this order.
     *
     * @return HasMany<OrderItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Get the payment record for this order.
     *
     * @return HasOne<Payment, $this>
     */
    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    /**
     * Determine whether the order is still active.
     */
    public function isActive(): bool
    {
        return in_array($this->fulfillment_status, self::ACTIVE_STATUSES, true);
    }

    /**
     * Total formatted as Indonesian Rupiah.
     *
     * @return Attribute<string, never>
     */
    protected function formattedTotal(): Attribute
    {
        return Attribute::get(fn (): string => 'Rp '.number_format((float) $this->total_amount, 0, ',', '.'));
    }

    /**
     * Human-readable label for the pickup slot.
     *
     * @return Attribute<string, never>
     */
    protected function pickupLabel(): Attribute
    {
        return Attribute::get(function (): string {
            return match ($this->pickup_time) {
                self::PICKUP_ISTIRAHAT_1 => 'Istirahat 1 (10:00 - 10:30)',
                self::PICKUP_ISTIRAHAT_2 => 'Istirahat 2 (12:30 - 13:15)',
                default => 'Langsung (POS)',
            };
        });
    }

    /**
     * Human-readable label for the fulfillment status.
     *
     * @return Attribute<string, never>
     */
    protected function statusLabel(): Attribute
    {
        return Attribute::get(function (): string {
            return match ($this->fulfillment_status) {
                self::STATUS_MENUNGGU_PEMBAYARAN => 'Menunggu Pembayaran',
                self::STATUS_MENUNGGU_ANTREAN => 'Menunggu Antrean',
                self::STATUS_SEDANG_DISIAPKAN => 'Sedang Disiapkan',
                self::STATUS_SIAP_DIAMBIL => 'Siap Diambil',
                self::STATUS_SELESAI => 'Selesai Diambil',
                self::STATUS_DIBATALKAN => 'Dibatalkan',
                default => $this->fulfillment_status,
            };
        });
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'total_amount' => 'decimal:2',
        ];
    }
}
