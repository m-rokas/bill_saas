<!DOCTYPE html>
<html lang="lt">
<head>
    <meta charset="UTF-8">
    <title>Sąskaita {{ $invoice->number }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1f2937; line-height: 1.5; }
        .container { padding: 40px; }
        .header { border-bottom: 3px solid #1f2937; padding-bottom: 20px; margin-bottom: 30px; }
        .header-row { display: flex; justify-content: space-between; }
        .logo { font-size: 22px; font-weight: bold; color: #1f2937; letter-spacing: -0.5px; }
        .invoice-meta { text-align: right; }
        .invoice-title { font-size: 24px; font-weight: bold; color: #1f2937; text-transform: uppercase; letter-spacing: 2px; }
        .invoice-number { color: #6b7280; margin-top: 5px; }
        .parties { display: flex; margin-bottom: 30px; }
        .party { width: 50%; }
        .party-title { font-size: 9px; color: #9ca3af; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px; font-weight: bold; }
        .party-name { font-size: 14px; font-weight: bold; margin-bottom: 5px; }
        .party-details { color: #4b5563; }
        .dates { display: flex; gap: 40px; margin-bottom: 30px; padding: 15px 0; border-top: 1px solid #e5e7eb; border-bottom: 1px solid #e5e7eb; }
        .date-item span:first-child { color: #9ca3af; font-size: 9px; text-transform: uppercase; }
        .date-item span:last-child { display: block; font-weight: bold; font-size: 13px; margin-top: 3px; }
        table { width: 100%; margin-bottom: 30px; }
        th { text-align: left; padding: 12px 0; border-bottom: 2px solid #1f2937; font-size: 9px; text-transform: uppercase; letter-spacing: 0.5px; color: #6b7280; }
        th:last-child { text-align: right; }
        td { padding: 15px 0; border-bottom: 1px solid #f3f4f6; }
        td:nth-child(2), td:nth-child(3), td:last-child { text-align: right; }
        .totals { display: flex; justify-content: flex-end; }
        .totals-table { width: 250px; }
        .totals-table tr td { padding: 8px 0; border: none; }
        .totals-table tr td:last-child { font-weight: bold; }
        .totals-table tr.grand td { border-top: 2px solid #1f2937; padding-top: 15px; font-size: 16px; }
        .bank-info { margin-top: 30px; padding-top: 20px; border-top: 1px solid #e5e7eb; }
        .bank-info-title { font-size: 9px; color: #9ca3af; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px; }
        .notes { margin-top: 30px; padding: 15px; background: #f9fafb; border-radius: 4px; }
        .notes-title { font-size: 9px; color: #9ca3af; text-transform: uppercase; margin-bottom: 8px; }
        .footer { margin-top: 40px; text-align: center; color: #9ca3af; font-size: 9px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <table style="width: 100%; border: none;"><tr>
                <td style="border: none; padding: 0; width: 50%;">
                    @if($branding?->logo_url)
                    <img src="{{ $branding->logo_url }}" alt="Logo" style="max-height: 40px;">
                    @else
                    <div class="logo">{{ $branding?->company_name ?? $invoice->user->name }}</div>
                    @endif
                </td>
                <td style="border: none; padding: 0; text-align: right;">
                    <div class="invoice-title">{{ isset($isProposal) && $isProposal ? 'Pasiūlymas' : 'Sąskaita' }}</div>
                    <div class="invoice-number">{{ $invoice->number }}</div>
                </td>
            </tr></table>
        </div>

        <div class="parties">
            <div class="party">
                <div class="party-title">Nuo</div>
                <div class="party-name">{{ $branding?->company_name ?? $invoice->user->name }}</div>
                <div class="party-details">
                    @if($branding?->company_address){{ $branding->company_address }}<br>@endif
                    @if($branding?->company_code)Įm. kodas: {{ $branding->company_code }}<br>@endif
                    @if($branding?->email){{ $branding->email }}@endif
                </div>
            </div>
            <div class="party">
                <div class="party-title">Kam</div>
                <div class="party-name">{{ $invoice->client->display_name }}</div>
                <div class="party-details">
                    @if($invoice->client->address){{ $invoice->client->address }}<br>@endif
                    @if($invoice->client->company_code)Įm. kodas: {{ $invoice->client->company_code }}<br>@endif
                    @if($invoice->client->email){{ $invoice->client->email }}@endif
                </div>
            </div>
        </div>

        <div class="dates">
            <div class="date-item"><span>Išrašyta</span><span>{{ $invoice->issue_date->format('Y-m-d') }}</span></div>
            <div class="date-item"><span>Apmokėti iki</span><span>{{ $invoice->due_date->format('Y-m-d') }}</span></div>
        </div>

        <table>
            <thead><tr><th>Aprašymas</th><th>Kiekis</th><th>Kaina</th><th>Suma</th></tr></thead>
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
            <table class="totals-table">
                <tr><td>Suma be PVM</td><td>€{{ number_format($invoice->subtotal, 2) }}</td></tr>
                <tr><td>PVM ({{ $invoice->tax_rate }}%)</td><td>€{{ number_format($invoice->tax_amount, 2) }}</td></tr>
                <tr class="grand"><td>Viso mokėti</td><td>€{{ number_format($invoice->total, 2) }}</td></tr>
            </table>
        </div>

        @if($branding?->bank_name || $branding?->bank_account)
        <div class="bank-info">
            <div class="bank-info-title">Mokėjimo duomenys</div>
            @if($branding->bank_name)Bankas: {{ $branding->bank_name }}<br>@endif
            @if($branding->bank_account)IBAN: {{ $branding->bank_account }}@endif
        </div>
        @endif

        @if($invoice->notes)
        <div class="notes">
            <div class="notes-title">Pastabos</div>
            {{ $invoice->notes }}
        </div>
        @endif

        <div class="footer">{{ $branding?->company_name ?? 'BillSaaS' }} • {{ now()->format('Y-m-d') }}</div>
    </div>
</body>
</html>
