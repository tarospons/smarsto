<?php

namespace App\Http\Controllers\Cashier;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    /**
     * Display sales report filtered by date range.
     */
    public function sales(Request $request): View
    {
        $startDate = $request->query('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->query('end_date', now()->toDateString());

        $paidPayments = Payment::query()
            ->where('payment_status', Payment::STATUS_PAID)
            ->whereDate('paid_at', '>=', $startDate)
            ->whereDate('paid_at', '<=', $endDate);

        $totalRevenue = (float) (clone $paidPayments)->sum('amount_due');
        $cashRevenue = (float) (clone $paidPayments)->where('payment_method', Payment::METHOD_TUNAI)->sum('amount_due');
        $qrisRevenue = (float) (clone $paidPayments)->where('payment_method', Payment::METHOD_QRIS)->sum('amount_due');
        $paidTransactionCount = (clone $paidPayments)->count();

        $topMenus = OrderItem::query()
            ->select('menu_name', DB::raw('SUM(quantity) as total_qty'), DB::raw('SUM(subtotal) as total_sales'))
            ->whereHas('order', function ($query) use ($startDate, $endDate): void {
                $query->where('fulfillment_status', '!=', Order::STATUS_DIBATALKAN)
                    ->whereDate('created_at', '>=', $startDate)
                    ->whereDate('created_at', '<=', $endDate);
            })
            ->groupBy('menu_name')
            ->orderByDesc('total_qty')
            ->limit(10)
            ->get();

        $orders = Order::query()
            ->with(['member', 'payment'])
            ->where('fulfillment_status', '!=', Order::STATUS_DIBATALKAN)
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->latest()
            ->limit(50)
            ->get();

        return view('pages.cashier.reports.sales', [
            'startDate' => $startDate,
            'endDate' => $endDate,
            'totalRevenue' => $totalRevenue,
            'cashRevenue' => $cashRevenue,
            'qrisRevenue' => $qrisRevenue,
            'paidTransactionCount' => $paidTransactionCount,
            'topMenus' => $topMenus,
            'orders' => $orders,
        ]);
    }

    /**
     * Export sales report as CSV file.
     */
    public function exportCsv(Request $request): StreamedResponse
    {
        $startDate = $request->query('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->query('end_date', now()->toDateString());

        $orders = Order::query()
            ->with(['member', 'payment'])
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->orderBy('created_at')
            ->get();

        $filename = "laporan-penjualan-smarsto-{$startDate}-sd-{$endDate}.csv";

        return response()->streamDownload(function () use ($orders): void {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'No Transaksi',
                'Antrean',
                'Tanggal',
                'Sumber',
                'Pelanggan',
                'Metode Pembayaran',
                'Status Bayar',
                'Status Pesanan',
                'Total (Rp)',
            ]);

            foreach ($orders as $order) {
                fputcsv($handle, [
                    $order->order_number,
                    $order->queue_number,
                    $order->created_at?->format('Y-m-d H:i:s'),
                    $order->order_source,
                    $order->member?->full_name ?? 'Walk-in',
                    $order->payment?->payment_method ?? '-',
                    $order->payment?->payment_status ?? '-',
                    $order->fulfillment_status,
                    (float) $order->total_amount,
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
