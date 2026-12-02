<?php

namespace App\Services;

use App\Models\Menu;
use RuntimeException;

class StockService
{
    /**
     * Deduct stock from a menu item safely.
     */
    public function deductStock(Menu $menu, int $quantity): void
    {
        if (! $menu->is_available || $menu->current_stock < $quantity) {
            throw new RuntimeException("Stok untuk {$menu->name} tidak mencukupi (tersisa {$menu->current_stock}).");
        }

        $menu->current_stock -= $quantity;

        if ($menu->current_stock <= 0) {
            $menu->current_stock = 0;
        }

        $menu->save();
    }

    /**
     * Restore stock to a menu item (e.g. when an order is cancelled).
     */
    public function restoreStock(Menu $menu, int $quantity): void
    {
        $menu->current_stock += max(0, $quantity);
        $menu->save();
    }

    /**
     * Update a menu's stock count and availability flag.
     */
    public function updateStock(Menu $menu, int $newStock, bool $isAvailable): Menu
    {
        $menu->current_stock = max(0, $newStock);
        $menu->is_available = $isAvailable;
        $menu->save();

        return $menu;
    }
}
