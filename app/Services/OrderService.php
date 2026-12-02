<?php

namespace App\Services;

use App\Models\CashierShift;
use App\Models\Member;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class OrderService
{
    public function __construct(
        public StockService $stockService,
    ) {}

    /**
     * Create a pre-order placed by a logged-in Member from the web catalog/cart.
     *
     * @param  array<int, array{menu_id: int, quantity: int, notes?: ?string}>  $cartItems
     */
    public function createMemberOrder(
        Member $member,
        array $cartItems,
        string $pickupTime,
        string $paymentMethod,
        ?string $orderNotes = null,
    ): Order {
        return DB::transaction(function () use ($member, $cartItems, $pickupTime, $paymentMethod, $orderNotes): Order {
            $lineItems = $this->prepareAndDeductItems($cartItems);
            $totalAmount = array_sum(array_column($lineItems, 'subtotal'));

            $order = Order::create([
                'order_number' => $this->generateOrderNumber(),
                'queue_number' => $this->generateQueueNumber(),
                'order_source' => Order::SOURCE_APP,
                'customer_type' => Order::CUSTOMER_MEMBER,
                'member_id' => $member->id,
                'pickup_time' => $pickupTime,
                'fulfillment_status' => Order::STATUS_MENUNGGU_PEMBAYARAN,
                'total_amount' => $totalAmount,
                'notes' => $orderNotes,
            ]);

            foreach ($lineItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $item['menu_id'],
                    'menu_name' => $item['menu_name'],
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'item_notes' => $item['item_notes'],
                    'subtotal' => $item['subtotal'],
                ]);
            }

            Payment::create([
                'order_id' => $order->id,
                'payment_method' => $paymentMethod,
                'payment_status' => Payment::STATUS_PENDING,
                'amount_due' => $totalAmount,
                'qris_reference' => $paymentMethod === Payment::METHOD_QRIS
                    ? 'QRIS-'.strtoupper(Str::random(10))
                    : null,
            ]);

            return $order->load(['items.menu', 'payment', 'member']);
        });
    }

    /**
     * Create an immediate order from the Cashier POS terminal (Walk-in or Member).
     *
     * @param  array<int, array{menu_id: int, quantity: int, notes?: ?string}>  $cartItems
     */
    public function createPosOrder(
        User $cashier,
        array $cartItems,
        string $customerType,
        ?int $memberId,
        string $paymentMethod,
        ?float $cashReceived,
        ?string $pickupTime = null,
        ?string $orderNotes = null,
    ): Order {
        return DB::transaction(function () use (
            $cashier,
            $cartItems,
            $customerType,
            $memberId,
            $paymentMethod,
            $cashReceived,
            $pickupTime,
            $orderNotes,
        ): Order {
            $lineItems = $this->prepareAndDeductItems($cartItems);
            $totalAmount = array_sum(array_column($lineItems, 'subtotal'));

            $cashChange = null;
            if ($paymentMethod === Payment::METHOD_TUNAI) {
                $received = (float) ($cashReceived ?? 0);
                if ($received < $totalAmount) {
                    throw new RuntimeException('Nominal uang tunai kurang dari total pembayaran.');
                }
                $cashChange = $received - $totalAmount;
            }

            $order = Order::create([
                'order_number' => $this->generateOrderNumber(),
                'queue_number' => $this->generateQueueNumber(),
                'order_source' => Order::SOURCE_POS,
                'customer_type' => $customerType,
                'member_id' => $customerType === Order::CUSTOMER_MEMBER ? $memberId : null,
                'cashier_user_id' => $cashier->id,
                'pickup_time' => $pickupTime,
                'fulfillment_status' => Order::STATUS_MENUNGGU_ANTREAN,
                'total_amount' => $totalAmount,
                'notes' => $orderNotes,
            ]);

            foreach ($lineItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $item['menu_id'],
                    'menu_name' => $item['menu_name'],
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'item_notes' => $item['item_notes'],
                    'subtotal' => $item['subtotal'],
                ]);
            }

            Payment::create([
                'order_id' => $order->id,
                'payment_method' => $paymentMethod,
                'payment_status' => Payment::STATUS_PAID,
                'amount_due' => $totalAmount,
                'cash_received' => $paymentMethod === Payment::METHOD_TUNAI ? $cashReceived : null,
                'cash_change' => $cashChange,
                'qris_reference' => $paymentMethod === Payment::METHOD_QRIS
                    ? 'QRIS-'.strtoupper(Str::random(10))
                    : null,
                'paid_at' => now(),
            ]);

            $this->recordSaleIntoActiveShift($cashier->id, $paymentMethod, $totalAmount);

            return $order->load(['items.menu', 'payment', 'member', 'cashier']);
        });
    }

    /**
     * Confirm QRIS payment for a pending order and move it to the kitchen queue.
     */
    public function confirmQrisPayment(Order $order): Order
    {
        return DB::transaction(function () use ($order): Order {
            $order->load('payment');

            if ($order->payment === null || $order->payment->payment_method !== Payment::METHOD_QRIS) {
                throw new RuntimeException('Pesanan ini tidak menggunakan metode pembayaran QRIS.');
            }

            if ($order->payment->payment_status !== Payment::STATUS_PAID) {
                $order->payment->update([
                    'payment_status' => Payment::STATUS_PAID,
                    'paid_at' => now(),
                ]);

                if ($order->fulfillment_status === Order::STATUS_MENUNGGU_PEMBAYARAN) {
                    $order->update([
                        'fulfillment_status' => Order::STATUS_MENUNGGU_ANTREAN,
                    ]);
                }

                $this->recordSaleIntoActiveShift(null, Payment::METHOD_QRIS, (float) $order->total_amount);
            }

            return $order->fresh(['items', 'payment', 'member']);
        });
    }

    /**
     * Confirm cash payment at the cashier counter for a Member's pending order.
     */
    public function confirmCashPayment(Order $order, User $cashier, ?float $cashReceived = null): Order
    {
        return DB::transaction(function () use ($order, $cashier, $cashReceived): Order {
            $order->load('payment');

            if ($order->payment === null) {
                throw new RuntimeException('Data pembayaran tidak ditemukan.');
            }

            if ($order->payment->payment_status === Payment::STATUS_PAID) {
                return $order;
            }

            $amountDue = (float) $order->payment->amount_due;
            $received = $cashReceived ?? $amountDue;

            if ($received < $amountDue) {
                throw new RuntimeException('Nominal tunai kurang dari total tagihan.');
            }

            $order->payment->update([
                'payment_status' => Payment::STATUS_PAID,
                'cash_received' => $order->payment->payment_method === Payment::METHOD_TUNAI ? $received : null,
                'cash_change' => $order->payment->payment_method === Payment::METHOD_TUNAI ? $received - $amountDue : null,
                'paid_at' => now(),
            ]);

            $order->update([
                'cashier_user_id' => $cashier->id,
                'fulfillment_status' => $order->fulfillment_status === Order::STATUS_MENUNGGU_PEMBAYARAN
                    ? Order::STATUS_MENUNGGU_ANTREAN
                    : $order->fulfillment_status,
            ]);

            $this->recordSaleIntoActiveShift($cashier->id, $order->payment->payment_method, $amountDue);

            return $order->fresh(['items', 'payment', 'member', 'cashier']);
        });
    }

    /**
     * Update an order's fulfillment status (Kitchen workflow).
     */
    public function updateFulfillmentStatus(Order $order, string $newStatus, ?User $cashier = null): Order
    {
        return DB::transaction(function () use ($order, $newStatus, $cashier): Order {
            $previousStatus = $order->fulfillment_status;

            if ($previousStatus === $newStatus) {
                return $order;
            }

            $order->fulfillment_status = $newStatus;

            if ($cashier !== null && $order->cashier_user_id === null) {
                $order->cashier_user_id = $cashier->id;
            }

            $order->save();

            if ($newStatus === Order::STATUS_DIBATALKAN && $previousStatus !== Order::STATUS_DIBATALKAN) {
                $order->load('items.menu', 'payment');

                foreach ($order->items as $item) {
                    if ($item->menu !== null) {
                        $this->stockService->restoreStock($item->menu, $item->quantity);
                    }
                }

                if ($order->payment !== null && $order->payment->payment_status === Payment::STATUS_PENDING) {
                    $order->payment->update([
                        'payment_status' => Payment::STATUS_CANCELLED,
                    ]);
                }
            }

            return $order->fresh(['items', 'payment', 'member']);
        });
    }

    /**
     * Validate and deduct menu stock, returning server-calculated line items.
     *
     * @param  array<int, array{menu_id: int, quantity: int, notes?: ?string}>  $cartItems
     * @return array<int, array{menu_id: int, menu_name: string, price: float, quantity: int, item_notes: ?string, subtotal: float}>
     */
    private function prepareAndDeductItems(array $cartItems): array
    {
        if (empty($cartItems)) {
            throw new RuntimeException('Keranjang belanja masih kosong.');
        }

        $lineItems = [];

        foreach ($cartItems as $cartItem) {
            $menu = Menu::query()->lockForUpdate()->find((int) $cartItem['menu_id']);

            if ($menu === null) {
                throw new RuntimeException('Salah satu menu tidak ditemukan.');
            }

            $quantity = (int) $cartItem['quantity'];
            if ($quantity < 1) {
                throw new RuntimeException("Jumlah untuk {$menu->name} minimal 1.");
            }

            $this->stockService->deductStock($menu, $quantity);

            $unitPrice = (float) $menu->price;
            $lineItems[] = [
                'menu_id' => $menu->id,
                'menu_name' => $menu->name,
                'price' => $unitPrice,
                'quantity' => $quantity,
                'item_notes' => isset($cartItem['notes']) && trim((string) $cartItem['notes']) !== ''
                    ? Str::limit(trim((string) $cartItem['notes']), 255, '')
                    : null,
                'subtotal' => $unitPrice * $quantity,
            ];
        }

        return $lineItems;
    }

    /**
     * Generate a unique human-readable order number (e.g. SM-20261202-001).
     */
    private function generateOrderNumber(): string
    {
        $prefix = 'SM-'.now()->format('Ymd').'-';
        $dailyCount = Order::query()
            ->whereDate('created_at', today())
            ->count() + 1;

        do {
            $candidate = $prefix.str_pad((string) $dailyCount, 3, '0', STR_PAD_LEFT);
            $exists = Order::query()->where('order_number', $candidate)->exists();
            $dailyCount++;
        } while ($exists);

        return $candidate;
    }

    /**
     * Generate a sequential daily queue ticket (e.g. A-001).
     */
    private function generateQueueNumber(): string
    {
        $dailyCount = Order::query()
            ->whereDate('created_at', today())
            ->count() + 1;

        return 'A-'.str_pad((string) $dailyCount, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Add a settled payment amount into the currently active cashier shift.
     */
    private function recordSaleIntoActiveShift(?int $cashierUserId, string $paymentMethod, float $amount): void
    {
        $shift = $cashierUserId !== null
            ? CashierShift::activeForCashier($cashierUserId)
            : null;

        if ($shift === null) {
            $shift = CashierShift::activeShiftsForResto()->first();
        }

        if ($shift === null) {
            return;
        }

        if ($paymentMethod === Payment::METHOD_TUNAI) {
            $shift->increment('total_cash_sales', $amount);
        } else {
            $shift->increment('total_qris_sales', $amount);
        }
    }
}
