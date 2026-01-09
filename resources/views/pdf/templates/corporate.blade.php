<!DOCTYPE html>
<html lang="lt">
<head>
    <meta charset="UTF-8">
    <title>Sąskaita {{ $invoice->number }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1f2937; }
        .container { padding: 30px; }
        .header { display: flex; justify-content: space-between; margin-bottom: 40px; padding-bottom: 20px; border-bottom: 1px solid #d1d5db; }
        .company-info { max-width: 300px; }
        .company-name { font-size: 18px; font-weight: bold; color: #111827; margin-bottom: 10px; }
        .company-details { font-size: 10px; color: #6b7280; line-height: 1.6; }
        .invoice-box { text-align: right; }
        .invoice-label { font-size: 28px; font-weight: bold; color: #dc2626; letter-spacing: 2px; }
        .invoice-number { font-size: 13px; color: #6b7280; margin-top: 8px; }
        .invoice-dates { margin-top: 15px; font-size: 11px; }
        .invoice-dates div { margin-bottom: 5px; }
        .invoice-dates span:first-child { color: #9ca3af; }
        .invoice-dates span:last-child { font-weight: bold; margin-left: 10px; }
        .client-section { background: #fef2f2; border-left: 4px solid #dc2626; padding: 20px; margin-bottom: 30px; }
        .section-label { font-size: 10px; color: #dc2626; font-weight: bold; text-transform: uppercase; margin-bottom: 8px; }
        .client-name { font-size: 14px; font-weight: bold; margin-bottom: 5px; }
        .client-details { font-size: 11px; color: #4b5563; }
        table { width: 100%; margin-bottom: 30px; border-collapse: collapse; }
        thead { background: #1f2937; }
        th { color: white; padding: 12px; text-align: left; font-size: 10px; text-transform: uppercase; }
        th:last-child { text-align: right; }
        tbody tr { border-bottom: 1px solid #e5e7eb; }
        tbody tr:nth-child(even) { background: #f9fafb; }
        td { padding: 12px; }
        td:nth-child(2), td:nth-child(3), td:last-child { text-align: right; }
        .totals-section { display: flex; justify-content: flex-end; }
        .totals-box { width: 280px; }
        .total-row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #e5e7eb; }
        .total-row:last-child { border-bottom: none; background: #dc2626; color: white; margin-top: 10px; padding: 15px; font-size: 14px; font-weight: bold; }
        .payment-section { margin-top: 30px; display: flex; gap: 30px; }
        .payment-box { flex: 1; padding: 15px; border: 1px solid #e5e7eb; border-radius: 4px; }
        .payment-title { font-size: 10px; color: #9ca3af; text-transform: uppercase; margin-bottom: 8px; }
        .footer { margin-top: 40px; text-align: center; font-size: 9px; color: #9ca3af; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="company-info">
                @if($branding?->logo_url)
                <img src="{{ $branding->logo_url }}" alt="Logo" style="max-height: 50px; margin-bottom: 10px;">
                @endif
                <div class="company-name">{{ $branding?->company_name ?? $invoice->user->name }}</div>
                <div class="company-details">
                    @if($branding?->company_address){{ $branding->company_address }}<br>@endif
                    @if($branding?->company_code)Įm. kodas: {{ $branding->company_code }}<br>@endif
                    @if($branding?->vat_code)PVM kodas: {{ $branding->vat_code }}<br>@endif
                    @if($branding?->phone)Tel: {{ $branding->phone }}<br>@endif
                    @if($branding?->email){{ $branding->email }}@endif
                </div>
            </div>
            <div class="invoice-box">
                <div class="invoice-label">{{ isset($isProposal) && $isProposal ? 'PASIŪLYMAS' : 'SĄSKAITA' }}</div>
                <div class="invoice-number">{{ $invoice->number }}</div>
                <div class="invoice-dates">
                    <div><span>Išrašyta:</span><span>{{ $invoice->issue_date->format('Y-m-d') }}</span></div>
                    <div><span>Apmokėti iki:</span><span>{{ $invoice->due_date->format('Y-m-d') }}</span></div>
                </div>
            </div>
        </div>

        <div class="client-section">
            <div class="section-label">Gavėjas</div>
            <div class="client-name">{{ $invoice->client->display_name }}</div>
            <div class="client-details">
                @if($invoice->client->company_code)Įm. kodas: {{ $invoice->client->company_code }} @endif
                @if($invoice->client->vat_code)• PVM: {{ $invoice->client->vat_code }}@endif
                @if($invoice->client->address)<br>{{ $invoice->client->address }}@endif
            </div>
        </div>

        <table>
            <thead><tr><th>Aprašymas</th><th>Kiekis</th><th>Vnt. kaina</th><th>Suma</th></tr></thead>
            <tbody>
                @foreach($invoice->lineItems as $item)
                <tr>
                    <td>{{ $item->description }}</td>
                    <td>{{ $item->quantity }} {{ $item->unit }}</td>
                    <td>€{{ number_format($item->unit_price, 2) }}</td>
                    <td><strong>€{{ number_format($item->total, 2) }}</strong></td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="totals-section">
            <div class="totals-box">
                <div class="total-row"><span>Suma be PVM:</span><span>€{{ number_format($invoice->subtotal, 2) }}</span></div>
                <div class="total-row"><span>PVM ({{ $invoice->tax_rate }}%)</span><span>€{{ number_format($invoice->tax_amount, 2) }}</span></div>
                <div class="total-row"><span>VISO MOKĖTI:</span><span>€{{ number_format($invoice->total, 2) }}</span></div>
            </div>
        </div>

        @if($branding?->bank_name || $branding?->bank_account)
        <div class="payment-section">
            <div class="payment-box">
                <div class="payment-title">Mokėjimo duomenys</div>
                <strong>{{ $branding->bank_name ?? '' }}</strong><br>
                {{ $branding->bank_account ?? '' }}
            </div>
            @if($invoice->notes)
            <div class="payment-box">
                <div class="payment-title">Pastabos</div>
                {{ $invoice->notes }}
            </div>
            @endif
        </div>
        @endif

        <div class="footer">Ačiū už bendradarbiavimą! • {{ $branding?->company_name ?? 'BillSaaS' }}</div>
    </div>
</body>
</html>
