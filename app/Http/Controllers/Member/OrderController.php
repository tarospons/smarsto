<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Display active orders, live queue ticket, and completed tab.
     */
    public function active(Request $request): View
    {
        $member = $request->user()->member;
        abort_if($member === null, 403);

        $activeOrders = Order::query()
            ->with(['items.menu', 'payment', 'cashier'])
            ->where('member_id', $member->id)
            ->whereIn('fulfillment_status', Order::ACTIVE_STATUSES)
            ->latest()
            ->get();

        $completedOrders = Order::query()
            ->with(['items.menu', 'payment'])
            ->where('member_id', $member->id)
            ->where('fulfillment_status', Order::STATUS_SELESAI)
            ->latest()
            ->limit(10)
            ->get();

        $selectedOrderId = $request->integer('order_id');
        $selectedOrder = $activeOrders->firstWhere('id', $selectedOrderId) ?? $activeOrders->first();

        $queuesAhead = 0;
        if ($selectedOrder !== null) {
            $queuesAhead = Order::query()
                ->whereIn('fulfillment_status', [Order::STATUS_MENUNGGU_ANTREAN, Order::STATUS_SEDANG_DISIAPKAN])
                ->where('id', '<', $selectedOrder->id)
                ->whereDate('created_at', today())
                ->count();
        }

        return view('pages.member.orders.active', [
            'activeOrders' => $activeOrders,
            'completedOrders' => $completedOrders,
            'selectedOrder' => $selectedOrder,
            'queuesAhead' => $queuesAhead,
            'activeTab' => $request->query('tab', 'active'),
        ]);
    }

    /**
     * Display order history with filters, monthly spending summary, and favorite menu.
     */
    public function history(Request $request): View
    {
        $member = $request->user()->member;
        abort_if($member === null, 403);

        $statusFilter = $request->query('status', 'all');
        $search = trim((string) $request->query('search', ''));

        $baseQuery = Order::query()->where('member_id', $member->id);

        $totalCount = (clone $baseQuery)->count();
        $completedCount = (clone $baseQuery)->where('fulfillment_status', Order::STATUS_SELESAI)->count();
        $cancelledCount = (clone $baseQuery)->where('fulfillment_status', Order::STATUS_DIBATALKAN)->count();

        $ordersQuery = Order::query()
            ->with(['items.menu.category', 'payment'])
            ->where('member_id', $member->id);

        if ($statusFilter === 'completed') {
            $ordersQuery->where('fulfillment_status', Order::STATUS_SELESAI);
        } elseif ($statusFilter === 'cancelled') {
            $ordersQuery->where('fulfillment_status', Order::STATUS_DIBATALKAN);
        }

        if ($search !== '') {
            $ordersQuery->where(function ($query) use ($search): void {
                $query->where('order_number', 'like', "%{$search}%")
                    ->orWhere('queue_number', 'like', "%{$search}%")
                    ->orWhereHas('items', function ($itemQuery) use ($search): void {
                        $itemQuery->where('menu_name', 'like', "%{$search}%");
                    });
            });
        }

        $orders = $ordersQuery->latest()->paginate(8)->withQueryString();

        // Monthly spending summary
        $monthStart = now()->startOfMonth();
        $monthlyOrders = Order::query()
            ->with('items.menu.category')
            ->where('member_id', $member->id)
            ->where('fulfillment_status', '!=', Order::STATUS_DIBATALKAN)
            ->where('created_at', '>=', $monthStart)
            ->get();

        $monthlyTotal = (float) $monthlyOrders->sum('total_amount');
        $monthlyFoodTotal = 0.0;
        $monthlyDrinkTotal = 0.0;

        foreach ($monthlyOrders as $monthlyOrder) {
            foreach ($monthlyOrder->items as $item) {
                $categoryName = strtolower($item->menu?->category?->name ?? '');
                if (str_contains($categoryName, 'minuman')) {
                    $monthlyDrinkTotal += (float) $item->subtotal;
                } else {
                    $monthlyFoodTotal += (float) $item->subtotal;
                }
            }
        }

        // Most frequently ordered menu this month
        $favoriteItem = OrderItem::query()
            ->select('menu_id', DB::raw('SUM(quantity) as total_qty'))
            ->whereHas('order', function ($query) use ($member): void {
                $query->where('member_id', $member->id)
                    ->where('fulfillment_status', '!=', Order::STATUS_DIBATALKAN);
            })
            ->groupBy('menu_id')
            ->orderByDesc('total_qty')
            ->with('menu')
            ->first();

        return view('pages.member.orders.history', [
            'orders' => $orders,
            'statusFilter' => $statusFilter,
            'search' => $search,
            'totalCount' => $totalCount,
            'completedCount' => $completedCount,
            'cancelledCount' => $cancelledCount,
            'monthlyOrderCount' => $monthlyOrders->count(),
            'monthlyTotal' => $monthlyTotal,
            'monthlyFoodTotal' => $monthlyFoodTotal,
            'monthlyDrinkTotal' => $monthlyDrinkTotal,
            'favoriteItem' => $favoriteItem,
        ]);
    }

    /**
     * Display digital receipt / detail page for a single order owned by the Member.
     */
    public function show(Request $request, Order $order): View
    {
        $order = $this->resolveAuthorizedOrder($request, $order);

        return view('pages.member.orders.show', [
            'order' => $order,
        ]);
    }

    /**
     * Download or stream the customer receipt as a PDF file.
     */
    public function receiptPdf(Request $request, Order $order): Response
    {
        $order = $this->resolveAuthorizedOrder($request, $order);

        $pdf = Pdf::loadView('pages.member.orders.pdf', [
            'order' => $order,
            'logoDataUri' => $this->logoDataUri(),
        ])->setPaper('a5', 'portrait');

        $filename = "struk-smarsto-{$order->order_number}.pdf";

        if ($request->boolean('preview')) {
            return $pdf->stream($filename);
        }

        return $pdf->download($filename);
    }

    /**
     * Authorize Member ownership of an order and eager-load receipt relations.
     */
    private function resolveAuthorizedOrder(Request $request, Order $order): Order
    {
        $member = $request->user()->member;

        if ($member === null || $order->member_id !== $member->id) {
            abort(403, 'Anda tidak memiliki akses ke pesanan ini.');
        }

        return $order->load(['items.menu', 'payment', 'member', 'cashier']);
    }

    /**
     * Return latest order status as JSON for live polling / refresh button.
     */
    public function statusJson(Request $request, Order $order): JsonResponse
    {
        $member = $request->user()->member;

        if ($member === null || $order->member_id !== $member->id) {
            abort(403);
        }

        $order->load('payment');

        return response()->json([
            'fulfillment_status' => $order->fulfillment_status,
            'status_label' => $order->status_label,
            'payment_status' => $order->payment?->payment_status,
            'updated_at' => $order->updated_at?->format('H:i').' WIB',
        ]);
    }
}
