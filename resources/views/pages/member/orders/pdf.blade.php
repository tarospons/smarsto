<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Digital #{{ $order->order_number }}</title>
    <style>
        @page {
            margin: 14mm 12mm;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #0f172a;
            margin: 0;
            line-height: 1.45;
        }

        .receipt-box {
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 14px 16px;
        }

        .header {
            text-align: center;
            border-bottom: 1px dashed #cbd5e1;
            padding-bottom: 10px;
            margin-bottom: 10px;
        }

        .brand-title {
            font-size: 14px;
            font-weight: bold;
            color: #0b6b47;
            margin: 4px 0 2px 0;
        }

        .brand-subtitle {
            font-size: 9px;
            color: #64748b;
            margin: 0 0 6px 0;
        }

        .status-badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 8.5px;
            font-weight: bold;
            background-color: #e7f7ef;
            color: #0b6b47;
        }

        table.info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
            border-bottom: 1px dashed #cbd5e1;
        }

        table.info-table td {
            padding: 2.5px 0;
            font-size: 9.5px;
            vertical-align: top;
        }

        table.info-table tr:last-child td {
            padding-bottom: 8px;
        }

        .label {
            color: #64748b;
            width: 42%;
        }

        .value {
            text-align: right;
            font-weight: 600;
        }

        .value-brand {
            color: #0b6b47;
            font-weight: bold;
        }

        .section-title {
            font-size: 9.5px;
            font-weight: bold;
            margin-bottom: 6px;
            color: #0f172a;
        }

        table.items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
            border-bottom: 1px dashed #cbd5e1;
        }

        table.items-table td {
            padding: 4px 0;
            font-size: 9.5px;
            vertical-align: top;
        }

        table.items-table tr:last-child td {
            padding-bottom: 8px;
        }

        .item-note {
            font-size: 8px;
            color: #64748b;
            font-style: italic;
        }

        table.totals-table {
            width: 100%;
            border-collapse: collapse;
        }

        table.totals-table td {
            padding: 2.5px 0;
            font-size: 9.5px;
        }

        .total-row td {
            font-size: 12px;
            font-weight: bold;
            padding-bottom: 5px;
        }

        .footer-note {
            text-align: center;
            font-size: 8.5px;
            color: #64748b;
            margin-top: 14px;
            padding-top: 8px;
            border-top: 1px dashed #cbd5e1;
        }
    </style>
</head>
<body>
    <div class="receipt-box">
        <div class="header">
            @if ($logoDataUri)
                <img src="{{ $logoDataUri }}" alt="Logo Smarsto" width="38" height="38">
            @endif
            <div class="brand-title">SMARSTO CANTEEN</div>
            <p class="brand-subtitle">Konter Utama Resto Pintar Sekolah</p>
            <span class="status-badge">{{ $order->status_label }}</span>
        </div>

        <table class="info-table">
            <tr>
                <td class="label">No. Transaksi</td>
                <td class="value"><strong>#{{ $order->order_number }}</strong></td>
            </tr>
            <tr>
                <td class="label">Nomor Antrean</td>
                <td class="value value-brand">#{{ $order->queue_number }}</td>
            </tr>
            <tr>
                <td class="label">Tanggal &amp; Waktu</td>
                <td class="value">{{ $order->created_at?->translatedFormat('d M Y, H:i') }} WIB</td>
            </tr>
            <tr>
                <td class="label">Pemesan</td>
                <td class="value">{{ $order->member?->full_name ?? 'Walk-in' }} ({{ $order->member?->department_or_class ?? '-' }})</td>
            </tr>
            <tr>
                <td class="label">Slot Pengambilan</td>
                <td class="value">{{ $order->pickup_label }}</td>
            </tr>
        </table>

        <div class="section-title">Rincian Pesanan</div>
        <table class="items-table">
            @foreach ($order->items as $item)
                <tr>
                    <td>
                        <div><strong>{{ $item->quantity }}x {{ $item->menu_name }}</strong></div>
                        @if ($item->item_notes)
                            <div class="item-note">Catatan: {{ $item->item_notes }}</div>
                        @endif
                    </td>
                    <td class="value">Rp {{ number_format((float) $item->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </table>

        <table class="totals-table">
            <tr class="total-row">
                <td>Total Pembayaran</td>
                <td class="value value-brand">{{ $order->formatted_total }}</td>
            </tr>
            <tr>
                <td class="label">Metode Pembayaran</td>
                <td class="value">{{ $order->payment?->payment_method ?? '-' }} ({{ $order->payment?->payment_status ?? '-' }})</td>
            </tr>
            @if ($order->payment?->cash_received !== null)
                <tr>
                    <td class="label">Tunai Diterima</td>
                    <td class="value">Rp {{ number_format((float) $order->payment->cash_received, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td class="label">Kembalian</td>
                    <td class="value">Rp {{ number_format((float) $order->payment->cash_change, 0, ',', '.') }}</td>
                </tr>
            @endif
        </table>

        <div class="footer-note">
            Terima kasih telah memesan di Smarsto!<br>
            Tunjukkan struk atau nomor antrean ini di Konter Utama.
        </div>
    </div>
</body>
</html>
