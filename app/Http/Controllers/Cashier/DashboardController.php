<?php

namespace App\Http\Controllers\Cashier;

use App\Http\Controllers\Controller;
use App\Models\CashierShift;
use App\Models\Menu;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the cashier dashboard with daily summary, active queue, and low stock alerts.
     */
    public function index(Request $request): View
    {
        $todayOrdersQuery = Order::query()
            ->whereDate('created_at', today())
            ->where('fulfillment_status', '!=', Order::STATUS_DIBATALKAN);

        $todayOrderCount = (clone $todayOrdersQuery)->count();
        $todayRevenue = (float) Payment::query()
            ->where('payment_status', Payment::STATUS_PAID)
            ->whereDate('paid_at', today())
            ->sum('amount_due');

        $todayCashRevenue = (float) Payment::query()
            ->where('payment_status', Payment::STATUS_PAID)
            ->where('payment_method', Payment::METHOD_TUNAI)
            ->whereDate('paid_at', today())
            ->sum('amount_due');

        $todayQrisRevenue = (float) Payment::query()
            ->where('payment_status', Payment::STATUS_PAID)
            ->where('payment_method', Payment::METHOD_QRIS)
            ->whereDate('paid_at', today())
            ->sum('amount_due');

        $activeQueueCount = Order::query()
            ->whereIn('fulfillment_status', Order::ACTIVE_STATUSES)
            ->count();

        $lowStockMenus = Menu::query()
            ->with('category')
            ->where(function ($query): void {
                $query->where('current_stock', '<=', Menu::LOW_STOCK_THRESHOLD)
                    ->orWhere('is_available', false);
            })
            ->orderBy('current_stock')
            ->limit(8)
            ->get();

        $recentOrders = Order::query()
            ->with(['member', 'payment', 'items'])
            ->latest()
            ->limit(8)
            ->get();

        $activeShift = CashierShift::activeForCashier($request->user()->id);
        $isRestoOpen = CashierShift::isRestoOpen();

        return view('pages.cashier.dashboard', [
            'todayOrderCount' => $todayOrderCount,
            'todayRevenue' => $todayRevenue,
            'todayCashRevenue' => $todayCashRevenue,
            'todayQrisRevenue' => $todayQrisRevenue,
            'activeQueueCount' => $activeQueueCount,
            'lowStockMenus' => $lowStockMenus,
            'recentOrders' => $recentOrders,
            'activeShift' => $activeShift,
            'isRestoOpen' => $isRestoOpen,
        ]);
    }
}
