<?php

namespace App\Http\Controllers\Cashier;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SalesController extends Controller
{
    /**
     * Display searchable & filterable sales transaction history.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $method = $request->query('method', 'all');
        $date = $request->query('date', '');

        $ordersQuery = Order::query()
            ->with(['member', 'payment', 'cashier', 'items'])
            ->latest();

        if ($search !== '') {
            $ordersQuery->where(function ($query) use ($search): void {
                $query->where('order_number', 'like', "%{$search}%")
                    ->orWhere('queue_number', 'like', "%{$search}%")
                    ->orWhereHas('member', function ($memberQuery) use ($search): void {
                        $memberQuery->where('full_name', 'like', "%{$search}%")
                            ->orWhere('identity_number', 'like', "%{$search}%");
                    });
            });
        }

        if ($method === 'TUNAI' || $method === 'QRIS') {
            $ordersQuery->whereHas('payment', function ($paymentQuery) use ($method): void {
                $paymentQuery->where('payment_method', $method);
            });
        }

        if ($date !== '') {
            $ordersQuery->whereDate('created_at', $date);
        }

        return view('pages.cashier.sales.index', [
            'orders' => $ordersQuery->paginate(15)->withQueryString(),
            'search' => $search,
            'method' => $method,
            'date' => $date,
        ]);
    }
}
