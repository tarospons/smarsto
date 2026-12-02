<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Http\Requests\Member\CheckoutRequest;
use App\Models\CashierShift;
use App\Models\Order;
use App\Models\Payment;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use RuntimeException;

class CheckoutController extends Controller
{
    public function __construct(
        public OrderService $orderService,
    ) {}

    /**
     * Display the checkout confirmation page.
     */
    public function index(Request $request): View
    {
        $user = $request->user()->load('member');
        $isRestoOpen = CashierShift::isRestoOpen();

        return view('pages.member.checkout.index', [
            'member' => $user->member,
            'breakSlots' => config('smarsto.break_slots'),
            'isRestoOpen' => $isRestoOpen,
        ]);
    }

    /**
     * Create a new Member order after validating stock and recalculating totals on the server.
     */
    public function store(CheckoutRequest $request): JsonResponse|RedirectResponse
    {
        $member = $request->user()->member;

        if ($member === null) {
            $message = 'Profil Member tidak ditemukan untuk akun ini.';
            if ($request->expectsJson()) {
                return response()->json(['message' => $message], 422);
            }

            return back()->with('error', $message);
        }

        $validated = $request->validated();

        try {
            $order = $this->orderService->createMemberOrder(
                member: $member,
                cartItems: $validated['items'],
                pickupTime: $validated['pickup_time'],
                paymentMethod: $validated['payment_method'],
                orderNotes: $validated['notes'] ?? null,
            );
        } catch (RuntimeException $exception) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $exception->getMessage()], 422);
            }

            return back()->with('error', $exception->getMessage());
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Pesanan berhasil dibuat.',
                'order' => [
                    'id' => $order->id,
                    'order_number' => $order->order_number,
                    'queue_number' => $order->queue_number,
                    'total_amount' => (float) $order->total_amount,
                    'formatted_total' => $order->formatted_total,
                    'payment_method' => $order->payment?->payment_method,
                    'qris_reference' => $order->payment?->qris_reference,
                    'confirm_qris_url' => route('orders.confirm-qris', $order),
                    'redirect_url' => route('orders.active', ['order_id' => $order->id]),
                ],
            ], 201);
        }

        return redirect()->route('orders.active', ['order_id' => $order->id])
            ->with('success', "Pesanan #{$order->order_number} berhasil dibuat dengan nomor antrean {$order->queue_number}.");
    }

    /**
     * Confirm QRIS payment from the QRIS modal on the Member side.
     */
    public function confirmQris(Request $request, Order $order): JsonResponse|RedirectResponse
    {
        $member = $request->user()->member;

        if ($member === null || $order->member_id !== $member->id) {
            abort(403, 'Anda tidak memiliki akses ke pesanan ini.');
        }

        try {
            $this->orderService->confirmQrisPayment($order);
        } catch (RuntimeException $exception) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $exception->getMessage()], 422);
            }

            return back()->with('error', $exception->getMessage());
        }

        $redirectUrl = route('orders.active', ['order_id' => $order->id]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Pembayaran QRIS terverifikasi. Pesanan diteruskan ke antrean dapur.',
                'redirect_url' => $redirectUrl,
            ]);
        }

        return redirect($redirectUrl)
            ->with('success', 'Pembayaran QRIS berhasil diverifikasi! Pesanan Anda sedang masuk antrean dapur.');
    }
}
