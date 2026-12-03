<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan Smarsto</title>
    <style>
        @page {
            margin: 18mm 14mm 16mm 14mm;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10.5px;
            color: #0f172a;
            margin: 0;
            line-height: 1.45;
        }

        .header-table {
            width: 100%;
            border-bottom: 2px solid #10b981;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }

        .header-table td {
            vertical-align: middle;
        }

        .brand-title {
            font-size: 16px;
            font-weight: bold;
            color: #0b6b47;
            margin: 0;
        }

        .brand-subtitle {
            font-size: 10px;
            color: #64748b;
            margin: 2px 0 0 0;
        }

        .meta-box {
            text-align: right;
            font-size: 9.5px;
            color: #334155;
        }

        .summary-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 8px 0;
            margin: 0 -8px 14px -8px;
        }

        .summary-card {
            width: 33.33%;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 9px 10px;
            background-color: #f8fafc;
        }

        .summary-card.highlight {
            background-color: #e7f7ef;
            border-color: #a7f3d0;
        }

        .summary-label {
            font-size: 9px;
            color: #64748b;
            text-transform: uppercase;
            margin-bottom: 3px;
        }

        .summary-value {
            font-size: 14px;
            font-weight: bold;
            color: #0f172a;
        }

        .summary-card.highlight .summary-value {
            color: #0b6b47;
        }

        .summary-note {
            font-size: 8.5px;
            color: #64748b;
            margin-top: 2px;
        }

        .section-title {
            font-size: 11.5px;
            font-weight: bold;
            color: #0f172a;
            margin: 12px 0 6px 0;
            padding-left: 6px;
            border-left: 3px solid #10b981;
        }

        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }

        table.data-table th {
            background-color: #f1f5f9;
            color: #334155;
            font-size: 9px;
            text-transform: uppercase;
            padding: 6px 7px;
            border-top: 1px solid #cbd5e1;
            border-bottom: 1px solid #cbd5e1;
            text-align: left;
        }

        table.data-table td {
            padding: 5.5px 7px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 9.5px;
            vertical-align: top;
        }

        .text-right {
            text-align: right !important;
        }

        .text-center {
            text-align: center !important;
        }

        .fw-bold {
            font-weight: bold;
        }

        .muted {
            color: #64748b;
            font-size: 8.5px;
        }

        .badge {
            display: inline-block;
            padding: 1.5px 5px;
            border-radius: 3px;
            font-size: 8px;
            font-weight: bold;
            background-color: #e2e8f0;
            color: #334155;
        }

        .badge-paid {
            background-color: #dcfce7;
            color: #166534;
        }

        .badge-pending {
            background-color: #fef3c7;
            color: #92400e;
        }

        .footer-note {
            margin-top: 10px;
            padding-top: 8px;
            border-top: 1px dashed #cbd5e1;
            font-size: 8.5px;
            color: #64748b;
            text-align: right;
        }
    </style>
</head>
<body>
    <table class="header-table" cellspacing="0" cellpadding="0">
        <tr>
            <td style="width: 48px;">
                @if ($logoDataUri)
                    <img src="{{ $logoDataUri }}" alt="Logo Smarsto" width="38" height="38">
                @endif
            </td>
            <td>
                <h1 class="brand-title">LAPORAN PENJUALAN SMARSTO</h1>
                <p class="brand-subtitle">Sistem Pemesanan &amp; POS Kantin Sekolah Pintar</p>
            </td>
            <td class="meta-box">
                <div><strong>Periode:</strong> {{ \Carbon\Carbon::parse($startDate)->translatedFormat('d M Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->translatedFormat('d M Y') }}</div>
                <div><strong>Dicetak:</strong> {{ $printedAt }}</div>
                <div><strong>Petugas:</strong> {{ $cashierIdentifier }}</div>
            </td>
        </tr>
    </table>

    <table class="summary-table" cellspacing="0" cellpadding="0">
        <tr>
            <td class="summary-card highlight">
                <div class="summary-label">Total Omzet Lunas</div>
                <div class="summary-value">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
                <div class="summary-note">{{ $paidTransactionCount }} transaksi lunas</div>
            </td>
            <td class="summary-card">
                <div class="summary-label">Total Pembayaran Tunai</div>
                <div class="summary-value">Rp {{ number_format($cashRevenue, 0, ',', '.') }}</div>
                <div class="summary-note">Metode Tunai lunas</div>
            </td>
            <td class="summary-card">
                <div class="summary-label">Total Pembayaran QRIS</div>
                <div class="summary-value">Rp {{ number_format($qrisRevenue, 0, ',', '.') }}</div>
                <div class="summary-note">Metode QRIS lunas</div>
            </td>
        </tr>
    </table>

    <div class="section-title">Menu Terlaris Periode Ini</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 6%;" class="text-center">No</th>
                <th>Nama Menu</th>
                <th style="width: 16%;" class="text-center">Terjual</th>
                <th style="width: 24%;" class="text-right">Omzet</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($topMenus as $index => $menuRow)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="fw-bold">{{ $menuRow->menu_name }}</td>
                    <td class="text-center">{{ $menuRow->total_qty }}</td>
                    <td class="text-right fw-bold">Rp {{ number_format((float) $menuRow->total_sales, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center muted">Belum ada data penjualan menu pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="section-title">Rincian Transaksi ({{ $orders->count() }} transaksi)</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 18%;">No. Transaksi</th>
                <th style="width: 14%;">Waktu</th>
                <th style="width: 20%;">Pelanggan</th>
                <th style="width: 12%;">Metode</th>
                <th style="width: 18%;">Status</th>
                <th style="width: 18%;" class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($orders as $order)
                <tr>
                    <td>
                        <div class="fw-bold">#{{ $order->order_number }}</div>
                        <div class="muted">Antrean #{{ $order->queue_number }} &bull; {{ $order->order_source }}</div>
                    </td>
                    <td>{{ $order->created_at?->format('d/m/Y H:i') }}</td>
                    <td>{{ $order->member?->full_name ?? 'Walk-in' }}</td>
                    <td>
                        <div>{{ $order->payment?->payment_method ?? '-' }}</div>
                        <span class="badge {{ $order->payment?->isPaid() ? 'badge-paid' : 'badge-pending' }}">
                            {{ $order->payment?->payment_status ?? '-' }}
                        </span>
                    </td>
                    <td>{{ $order->status_label }}</td>
                    <td class="text-right fw-bold">{{ $order->formatted_total }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center muted">Tidak ada transaksi pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer-note">
        Dokumen ini digenerate otomatis oleh Smarsto POS &bull; {{ $printedAt }}
    </div>
</body>
</html>
