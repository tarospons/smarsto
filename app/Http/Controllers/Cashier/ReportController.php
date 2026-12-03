<?php

namespace App\Http\Controllers\Cashier;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    /**
     * Display sales report filtered by date range.
     */
    public function sales(Request $request): View
    {
        $startDate = (string) $request->query('start_date', now()->startOfMonth()->toDateString());
        $endDate = (string) $request->query('end_date', now()->toDateString());

        return view('pages.cashier.reports.sales', $this->buildSalesReportData($startDate, $endDate, 50));
    }

    /**
     * Export or stream sales report as PDF file.
     */
    public function exportPdf(Request $request): Response
    {
        $startDate = (string) $request->query('start_date', now()->startOfMonth()->toDateString());
        $endDate = (string) $request->query('end_date', now()->toDateString());

        $reportData = $this->buildSalesReportData($startDate, $endDate);
        $reportData['logoDataUri'] = $this->logoDataUri();
        $reportData['printedAt'] = now()->translatedFormat('d M Y, H:i').' WIB';
        $reportData['cashierIdentifier'] = $request->user()?->identifier ?? 'Kasir';

        $pdf = Pdf::loadView('pages.cashier.reports.pdf', $reportData)
            ->setPaper('a4', 'portrait');

        $filename = "laporan-penjualan-smarsto-{$startDate}-sd-{$endDate}.pdf";

        if ($request->boolean('preview')) {
            return $pdf->stream($filename);
        }

        return $pdf->download($filename);
    }

    /**
     * Build shared sales report metrics, top menus, and order records for a date range.
     *
     * @return array{
     *     startDate: string,
     *     endDate: string,
     *     totalRevenue: float,
     *     cashRevenue: float,
     *     qrisRevenue: float,
     *     paidTransactionCount: int,
     *     topMenus: Collection<int, OrderItem>,
     *     orders: Collection<int, Order>
     * }
     */
    private function buildSalesReportData(string $startDate, string $endDate, ?int $orderLimit = null): array
    {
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

        $ordersQuery = Order::query()
            ->with(['member', 'payment'])
            ->where('fulfillment_status', '!=', Order::STATUS_DIBATALKAN)
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->latest();

        if ($orderLimit !== null) {
            $ordersQuery->limit($orderLimit);
        }

        $orders = $ordersQuery->get();

        return [
            'startDate' => $startDate,
            'endDate' => $endDate,
            'totalRevenue' => $totalRevenue,
            'cashRevenue' => $cashRevenue,
            'qrisRevenue' => $qrisRevenue,
            'paidTransactionCount' => $paidTransactionCount,
            'topMenus' => $topMenus,
            'orders' => $orders,
        ];
    }
}
