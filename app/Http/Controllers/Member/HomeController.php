<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\CashierShift;
use App\Models\Category;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Number of menus shown as popular search suggestions.
     */
    private const POPULAR_MENU_LIMIT = 3;

    /**
     * Display the public home page with the menu catalog.
     */
    public function index(Request $request): View
    {
        $searchKeyword = trim((string) $request->query('search', ''));

        $categories = Category::query()
            ->orderBy('display_order')
            ->orderBy('name')
            ->get();

        $menus = Menu::query()
            ->with('category')
            ->search($searchKeyword)
            ->orderByRaw('(is_available = 1 AND current_stock > 0) DESC')
            ->orderBy('name')
            ->get();

        $popularMenus = Menu::query()
            ->orderable()
            ->withSum('orderItems as total_ordered_quantity', 'quantity')
            ->orderByDesc('total_ordered_quantity')
            ->orderBy('name')
            ->limit(self::POPULAR_MENU_LIMIT)
            ->get();

        $activeShifts = CashierShift::activeShiftsForResto();
        $latestShiftEnd = $activeShifts->pluck('end_time')->filter()->sortDesc()->first();

        return view('pages.public.home', [
            'categories' => $categories,
            'menus' => $menus,
            'popularMenus' => $popularMenus,
            'featuredMenu' => $popularMenus->first(),
            'searchKeyword' => $searchKeyword,
            'operationalHours' => config('smarsto.operational_hours'),
            'breakSlots' => config('smarsto.break_slots'),
            'isRestoOpen' => $activeShifts->isNotEmpty(),
            'latestShiftEnd' => $latestShiftEnd,
        ]);
    }
}
