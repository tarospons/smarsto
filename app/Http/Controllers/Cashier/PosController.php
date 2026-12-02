<?php

namespace App\Http\Controllers\Cashier;

use App\Http\Controllers\Controller;
use App\Http\Requests\Cashier\StorePosOrderRequest;
use App\Models\CashierShift;
use App\Models\Category;
use App\Models\Member;
use App\Models\Menu;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use RuntimeException;

class PosController extends Controller
{
    public function __construct(
        public OrderService $orderService,
    ) {}

    /**
     * Display the interactive Cashier POS terminal.
     */
    public function index(Request $request): View
    {
        $categories = Category::query()
            ->orderBy('display_order')
            ->orderBy('name')
            ->get();

        $menus = Menu::query()
            ->with('category')
            ->orderByRaw('(is_available = 1 AND current_stock > 0) DESC')
            ->orderBy('name')
            ->get();

        $activeShift = CashierShift::activeForCashier($request->user()->id);

        return view('pages.cashier.pos.index', [
            'categories' => $categories,
            'menus' => $menus,
            'activeShift' => $activeShift,
        ]);
    }

    /**
     * Search registered Members (Siswa / Guru / Staf) by name, NISN/NIP, or class/level filter.
     */
    public function searchMembers(Request $request): JsonResponse
    {
        $keyword = trim((string) $request->query('q', ''));
        $level = trim((string) $request->query('level', ''));

        $membersQuery = Member::query()->orderBy('full_name');

        if ($keyword !== '') {
            $membersQuery->where(function ($query) use ($keyword): void {
                $query->where('full_name', 'like', "%{$keyword}%")
                    ->orWhere('identity_number', 'like', "%{$keyword}%")
                    ->orWhere('department_or_class', 'like', "%{$keyword}%");
            });
        }

        if ($level !== '' && $level !== 'ALL') {
            if ($level === 'GURU') {
                $membersQuery->whereIn('member_type', [Member::TYPE_GURU, Member::TYPE_STAF]);
            } else {
                $membersQuery->where('department_or_class', 'like', "%{$level}%");
            }
        }

        $members = $membersQuery->limit(25)->get()->map(fn (Member $member): array => [
            'id' => $member->id,
            'full_name' => $member->full_name,
            'identity_number' => $member->identity_number,
            'member_type' => $member->member_type,
            'department_or_class' => $member->department_or_class,
        ]);

        return response()->json([
            'members' => $members,
        ]);
    }

    /**
     * Process a POS transaction (Walk-in or Member, Cash or QRIS).
     */
    public function store(StorePosOrderRequest $request): JsonResponse
    {
        if (CashierShift::activeForCashier($request->user()->id) === null) {
            return response()->json([
                'message' => 'Shift kasir Anda belum dibuka atau jam shift sudah berakhir. Silakan buka shift terlebih dahulu.',
            ], 422);
        }

        $validated = $request->validated();

        try {
            $order = $this->orderService->createPosOrder(
                cashier: $request->user(),
                cartItems: $validated['items'],
                customerType: $validated['customer_type'],
                memberId: $validated['member_id'] ?? null,
                paymentMethod: $validated['payment_method'],
                cashReceived: isset($validated['cash_received']) ? (float) $validated['cash_received'] : null,
                pickupTime: $validated['pickup_time'] ?? null,
                orderNotes: $validated['notes'] ?? null,
            );
        } catch (RuntimeException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }

        return response()->json([
            'message' => 'Transaksi berhasil diselesaikan dan masuk ke antrean dapur.',
            'order' => [
                'id' => $order->id,
                'order_number' => $order->order_number,
                'queue_number' => $order->queue_number,
                'customer_name' => $order->member?->full_name ?? 'Pelanggan Walk-in',
                'total_amount' => (float) $order->total_amount,
                'formatted_total' => $order->formatted_total,
                'payment_method' => $order->payment?->payment_method,
                'cash_received' => $order->payment?->cash_received !== null ? (float) $order->payment->cash_received : null,
                'cash_change' => $order->payment?->cash_change !== null ? (float) $order->payment->cash_change : null,
                'created_at' => $order->created_at?->format('d M Y, H:i').' WIB',
                'items' => $order->items->map(fn ($item): array => [
                    'menu_name' => $item->menu_name,
                    'quantity' => $item->quantity,
                    'price' => (float) $item->price,
                    'subtotal' => (float) $item->subtotal,
                ]),
            ],
        ], 201);
    }
}
