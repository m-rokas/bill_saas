<!DOCTYPE html>
<html lang="lt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sąskaita {{ $invoice->number }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
        }

        .header {
            text-align: center;
            margin-bottom: 40px;
        }

        .logo {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }

        .logo-icon {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, #8b5cf6, #d946ef);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logo-text {
            font-size: 24px;
            font-weight: bold;
            background: linear-gradient(135deg, #a78bfa, #f472b6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .invoice-card {
            background: white;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        .invoice-header {
            padding: 40px;
            border-bottom: 1px solid #e5e7eb;
        }

        .invoice-title {
            font-size: 28px;
            font-weight: bold;
            color: #111827;
        }

        .invoice-number {
            color: #6b7280;
            margin-top: 5px;
        }

        .status {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 9999px;
            font-size: 14px;
            font-weight: 600;
            margin-top: 15px;
        }

        .status-paid {
            background: rgba(34, 197, 94, 0.2);
            color: #16a34a;
        }

        .status-sent {
            background: rgba(59, 130, 246, 0.2);
            color: #2563eb;
        }

        .status-overdue {
            background: rgba(239, 68, 68, 0.2);
            color: #dc2626;
        }

        .status-draft {
            background: #e5e7eb;
            color: #6b7280;
        }

        .invoice-body {
            padding: 40px;
        }

        .parties {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            margin-bottom: 40px;
        }

        .party-title {
            font-size: 12px;
            font-weight: 600;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 12px;
        }

        .party-name {
            font-size: 18px;
            font-weight: 600;
            color: #111827;
            margin-bottom: 8px;
        }

        .party-details {
            color: #4b5563;
            line-height: 1.6;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        th {
            background: #f9fafb;
            padding: 16px;
            text-align: left;
            font-size: 12px;
            font-weight: 600;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        th:last-child {
            text-align: right;
        }

        td {
            padding: 20px 16px;
            border-bottom: 1px solid #f3f4f6;
        }

        td:nth-child(2),
        td:nth-child(3),
        td:last-child {
            text-align: right;
        }

        td:last-child {
            font-weight: 600;
        }

        .totals {
            margin-left: auto;
            width: 300px;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
        }

        .total-label {
            color: #6b7280;
        }

        .total-value {
            font-weight: 600;
            color: #111827;
        }

        .grand-total {
            border-top: 2px solid #e5e7eb;
            margin-top: 12px;
            padding-top: 16px;
            font-size: 20px;
        }

        .grand-total .total-value {
            color: #8b5cf6;
        }

        .actions {
            text-align: center;
            padding: 30px;
            background: #f9fafb;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 14px 28px;
            border-radius: 12px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s;
        }

        .btn-primary {
            background: linear-gradient(135deg, #8b5cf6, #d946ef);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -10px rgba(139, 92, 246, 0.5);
        }

        .footer {
            text-align: center;
            padding: 30px;
            color: rgba(255, 255, 255, 0.5);
            font-size: 14px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <div class="logo">
                <div class="logo-icon">
                    <svg width="28" height="28" fill="none" stroke="white" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <span class="logo-text">BillSaaS</span>
            </div>
        </div>

        <div class="invoice-card">
            <div class="invoice-header">
                <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                    <div>
                        <div class="invoice-title">Sąskaita Faktūra</div>
                        <div class="invoice-number">Nr. {{ $invoice->number }}</div>
                        <span class="status status-{{ $invoice->status }}">
                            {{ $invoice->status_label }}
                        </span>
                    </div>
                    <div style="text-align: right;">
                        <div style="color: #6b7280; font-size: 14px;">Išrašyta</div>
                        <div style="font-weight: 600; color: #111827;">{{ $invoice->issue_date->format('Y-m-d') }}</div>
                        <div style="color: #6b7280; font-size: 14px; margin-top: 10px;">Apmokėti iki</div>
                        <div style="font-weight: 600; color: #111827;">{{ $invoice->due_date->format('Y-m-d') }}</div>
                    </div>
                </div>
            </div>

            <div class="invoice-body">
                <div class="parties">
                    <div>
                        <div class="party-title">Nuo</div>
                        <div class="party-name">
                            {{ $invoice->user->brandingSetting?->company_name ?? $invoice->user->name }}</div>
                        <div class="party-details">
                            @if($invoice->user->brandingSetting?->company_address){{ $invoice->user->brandingSetting->company_address }}<br>@endif
                            @if($invoice->user->brandingSetting?->email){{ $invoice->user->brandingSetting->email }}@endif
                        </div>
                    </div>
                    <div>
                        <div class="party-title">Kam</div>
                        <div class="party-name">{{ $invoice->client->display_name }}</div>
                        <div class="party-details">
                            @if($invoice->client->address){{ $invoice->client->address }}<br>@endif
                            @if($invoice->client->email){{ $invoice->client->email }}@endif
                        </div>
                    </div>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th>Aprašymas</th>
                            <th>Kiekis</th>
                            <th>Kaina</th>
                            <th>Suma</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($invoice->lineItems as $item)
                            <tr>
                                <td>{{ $item->description }}</td>
                                <td>{{ $item->quantity }} {{ $item->unit }}</td>
                                <td>€{{ number_format($item->unit_price, 2) }}</td>
                                <td>€{{ number_format($item->total, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="totals">
                    <div class="total-row">
                        <span class="total-label">Suma be PVM:</span>
                        <span class="total-value">€{{ number_format($invoice->subtotal, 2) }}</span>
                    </div>
                    <div class="total-row">
                        <span class="total-label">PVM ({{ $invoice->tax_rate }}%):</span>
                        <span class="total-value">€{{ number_format($invoice->tax_amount, 2) }}</span>
                    </div>
                    <div class="total-row grand-total">
                        <span class="total-label">Viso mokėti:</span>
                        <span class="total-value">€{{ number_format($invoice->total, 2) }}</span>
                    </div>
                </div>
            </div>

            <div class="actions">
                <a href="{{ route('portal.invoice.pdf', $invoice->uuid) }}" class="btn btn-primary">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Atsisiųsti PDF
                </a>
            </div>
        </div>

        <div class="footer">
            Sąskaita sugeneruota su BillSaaS
        </div>
    </div>
</body>

</html>