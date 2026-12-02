<?php

namespace App\Http\Controllers\Cashier;

use App\Http\Controllers\Controller;
use App\Models\CashierShift;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;

class KitchenController extends Controller
{
    public function __construct(
        public OrderService $orderService,
    ) {}

    /**
     * Display the Kitchen Display System (KDS) queue cards.
     */
    public function index(Request $request): View
    {
        $slotFilter = $request->query('slot', 'all');

        $ordersQuery = Order::query()
            ->with(['items', 'member', 'payment'])
            ->whereIn('fulfillment_status', Order::ACTIVE_STATUSES)
            ->orderByRaw("CASE fulfillment_status
                WHEN 'SIAP_DIAMBIL' THEN 1
                WHEN 'SEDANG_DISIAPKAN' THEN 2
                WHEN 'MENUNGGU_ANTREAN' THEN 3
                WHEN 'MENUNGGU_PEMBAYARAN' THEN 4
                ELSE 5 END")
            ->orderBy('created_at');

        if ($slotFilter === Order::PICKUP_ISTIRAHAT_1 || $slotFilter === Order::PICKUP_ISTIRAHAT_2) {
            $ordersQuery->where('pickup_time', $slotFilter);
        } elseif ($slotFilter === 'POS') {
            $ordersQuery->where('order_source', Order::SOURCE_POS);
        }

        $orders = $ordersQuery->get();
        $activeShift = CashierShift::activeForCashier($request->user()->id);

        return view('pages.cashier.kitchen.index', [
            'orders' => $orders,
            'slotFilter' => $slotFilter,
            'activeShift' => $activeShift,
        ]);
    }

    /**
     * Update an order's fulfillment status (Mulai Masak, Siap Diambil, Selesai, Batalkan).
     */
    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        if (CashierShift::activeForCashier($request->user()->id) === null) {
            return back()->with('error', 'Shift kasir Anda belum dibuka atau jam shift sudah berakhir. Buka shift terlebih dahulu untuk memproses antrean dapur.');
        }

        $validated = $request->validate([
            'fulfillment_status' => [
                'required',
                Rule::in([
                    Order::STATUS_MENUNGGU_ANTREAN,
                    Order::STATUS_SEDANG_DISIAPKAN,
                    Order::STATUS_SIAP_DIAMBIL,
                    Order::STATUS_SELESAI,
                    Order::STATUS_DIBATALKAN,
                ]),
            ],
        ]);

        $this->orderService->updateFulfillmentStatus($order, $validated['fulfillment_status'], $request->user());

        return back()->with('success', "Status pesanan #{$order->queue_number} diperbarui.");
    }

    /**
     * Confirm payment at cashier counter for a Member's pending cash/QRIS order.
     */
    public function confirmPayment(Request $request, Order $order): RedirectResponse
    {
        if (CashierShift::activeForCashier($request->user()->id) === null) {
            return back()->with('error', 'Shift kasir Anda belum dibuka atau jam shift sudah berakhir. Buka shift terlebih dahulu untuk menerima pembayaran.');
        }

        try {
            $this->orderService->confirmCashPayment($order, $request->user());
        } catch (RuntimeException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return back()->with('success', "Pembayaran pesanan #{$order->queue_number} telah dikonfirmasi LUNAS.");
    }
}
