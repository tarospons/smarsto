<?php

namespace App\Models;

use Database\Factories\MenuFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

#[Fillable(['category_id', 'name', 'description', 'price', 'image_url', 'current_stock', 'is_available'])]
class Menu extends Model
{
    /** @use HasFactory<MenuFactory> */
    use HasFactory;

    /**
     * Stock at or below this amount is shown as a limited portion.
     */
    public const LOW_STOCK_THRESHOLD = 10;

    /**
     * Get the category of this menu.
     *
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the order items that reference this menu.
     *
     * @return HasMany<OrderItem, $this>
     */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Determine whether the menu can no longer be ordered.
     */
    public function isSoldOut(): bool
    {
        return ! $this->is_available || $this->current_stock <= 0;
    }

    /**
     * Determine whether the remaining stock is running low.
     */
    public function isLowStock(): bool
    {
        return ! $this->isSoldOut() && $this->current_stock <= self::LOW_STOCK_THRESHOLD;
    }

    /**
     * Only include menus that can currently be ordered.
     *
     * @param  Builder<Menu>  $query
     */
    #[Scope]
    protected function orderable(Builder $query): void
    {
        $query->where('is_available', true)->where('current_stock', '>', 0);
    }

    /**
     * Filter menus by name or description.
     *
     * @param  Builder<Menu>  $query
     */
    #[Scope]
    protected function search(Builder $query, ?string $keyword): void
    {
        if (blank($keyword)) {
            return;
        }

        $query->where(function (Builder $searchQuery) use ($keyword): void {
            $searchQuery->where('name', 'like', "%{$keyword}%")
                ->orWhere('description', 'like', "%{$keyword}%");
        });
    }

    /**
     * Price formatted as Indonesian Rupiah, e.g. "Rp 18.000".
     *
     * @return Attribute<string, never>
     */
    protected function formattedPrice(): Attribute
    {
        return Attribute::get(fn (): string => 'Rp '.number_format((float) $this->price, 0, ',', '.'));
    }

    /**
     * Browser-accessible URL of the menu image, or null when no image is set.
     *
     * @return Attribute<string|null, never>
     */
    protected function imageSource(): Attribute
    {
        return Attribute::get(function (): ?string {
            if (blank($this->image_url)) {
                return null;
            }

            if (Str::startsWith($this->image_url, ['http://', 'https://'])) {
                return $this->image_url;
            }

            if (Str::startsWith($this->image_url, 'assets/')) {
                return asset($this->image_url);
            }

            return asset('storage/'.ltrim($this->image_url, '/'));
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
            'price' => 'decimal:2',
            'current_stock' => 'integer',
            'is_available' => 'boolean',
        ];
    }
}
