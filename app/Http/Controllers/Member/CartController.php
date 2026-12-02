<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\CashierShift;
use App\Models\Menu;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    /**
     * Display the shopping cart page (works for guests & logged-in members).
     */
    public function index(Request $request): View
    {
        $user = $request->user()?->load('member');
        $isRestoOpen = CashierShift::isRestoOpen();

        return view('pages.member.cart.index', [
            'member' => $user?->member,
            'breakSlots' => config('smarsto.break_slots'),
            'isRestoOpen' => $isRestoOpen,
        ]);
    }

    /**
     * Return fresh database details (price, stock, image, category) for items stored in browser localStorage.
     */
    public function sync(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'menu_ids' => ['required', 'array'],
            'menu_ids.*' => ['integer'],
        ]);

        $menus = Menu::query()
            ->with('category')
            ->whereIn('id', $validated['menu_ids'])
            ->get()
            ->keyBy('id')
            ->map(fn (Menu $menu): array => [
                'id' => $menu->id,
                'name' => $menu->name,
                'category_name' => $menu->category?->name ?? 'Menu Kantin',
                'price' => (float) $menu->price,
                'formatted_price' => $menu->formatted_price,
                'current_stock' => $menu->current_stock,
                'is_available' => $menu->is_available && $menu->current_stock > 0,
                'image_source' => $menu->image_source,
            ]);

        return response()->json([
            'menus' => $menus,
        ]);
    }
}
