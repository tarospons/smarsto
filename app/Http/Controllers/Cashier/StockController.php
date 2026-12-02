<?php

namespace App\Http\Controllers\Cashier;

use App\Http\Controllers\Controller;
use App\Http\Requests\Cashier\UpdateStockRequest;
use App\Models\Category;
use App\Models\Menu;
use App\Services\StockService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StockController extends Controller
{
    public function __construct(
        public StockService $stockService,
    ) {}

    /**
     * Display real-time menu stock and availability controls.
     */
    public function index(Request $request): View
    {
        $categoryId = $request->integer('category_id');

        $menusQuery = Menu::query()->with('category')->orderBy('current_stock')->orderBy('name');

        if ($categoryId > 0) {
            $menusQuery->where('category_id', $categoryId);
        }

        return view('pages.cashier.stock.index', [
            'menus' => $menusQuery->get(),
            'categories' => Category::query()->orderBy('display_order')->get(),
            'categoryId' => $categoryId,
        ]);
    }

    /**
     * Update a menu's stock count and availability toggle.
     */
    public function update(UpdateStockRequest $request, Menu $menu): JsonResponse|RedirectResponse
    {
        $validated = $request->validated();

        $updatedMenu = $this->stockService->updateStock(
            menu: $menu,
            newStock: (int) $validated['current_stock'],
            isAvailable: (bool) $validated['is_available'],
        );

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Stok berhasil diperbarui.',
                'current_stock' => $updatedMenu->current_stock,
                'is_available' => $updatedMenu->is_available,
            ]);
        }

        return back()->with('success', "Stok {$updatedMenu->name} diperbarui ({$updatedMenu->current_stock} porsi).");
    }
}
