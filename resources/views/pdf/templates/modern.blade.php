<!DOCTYPE html>
<html lang="lt">
<head>
    <meta charset="UTF-8">
    <title>Sąskaita {{ $invoice->number }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1f2937; line-height: 1.4; background: #f8fafc; }
        .container { max-width: 800px; margin: 0 auto; background: white; }
        .header { background: linear-gradient(135deg, {{ $branding?->primary_color ?? '#3b82f6' }}, {{ $branding?->accent_color ?? '#8b5cf6' }}); color: white; padding: 30px; }
        .header-content { display: flex; justify-content: space-between; align-items: center; }
        .logo { font-size: 24px; font-weight: bold; }
        .invoice-info { text-align: right; }
        .invoice-title { font-size: 12px; opacity: 0.9; text-transform: uppercase; letter-spacing: 1px; }
        .invoice-number { font-size: 20px; font-weight: bold; margin-top: 5px; }
        .body { padding: 30px; }
        .parties { display: flex; justify-content: space-between; margin-bottom: 30px; padding-bottom: 20px; border-bottom: 2px solid #e5e7eb; }
        .party { width: 45%; }
        .party-label { font-size: 10px; color: {{ $branding?->primary_color ?? '#3b82f6' }}; text-transform: uppercase; font-weight: bold; letter-spacing: 0.5px; margin-bottom: 8px; }
        .party-name { font-size: 15px; font-weight: bold; color: #1f2937; margin-bottom: 5px; }
        .party-details { color: #6b7280; font-size: 11px; line-height: 1.6; }
        .dates-row { display: flex; gap: 30px; margin-bottom: 25px; }
        .date-box { background: #f3f4f6; padding: 12px 20px; border-radius: 8px; }
        .date-label { font-size: 10px; color: #6b7280; text-transform: uppercase; }
        .date-value { font-size: 14px; font-weight: bold; color: #1f2937; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 25px; }
        th { background: {{ $branding?->primary_color ?? '#3b82f6' }}; color: white; padding: 12px; text-align: left; font-size: 10px; text-transform: uppercase; letter-spacing: 0.5px; }
        th:last-child { text-align: right; }
        td { padding: 14px 12px; border-bottom: 1px solid #e5e7eb; }
        td:nth-child(2), td:nth-child(3), td:last-child { text-align: right; }
        td:last-child { font-weight: bold; color: {{ $branding?->primary_color ?? '#3b82f6' }}; }
        .totals { display: flex; justify-content: flex-end; }
        .totals-box { width: 280px; background: #f8fafc; border-radius: 8px; padding: 15px; }
        .total-row { display: flex; justify-content: space-between; padding: 8px 0; }
        .total-row.grand { border-top: 2px solid {{ $branding?->primary_color ?? '#3b82f6' }}; margin-top: 8px; padding-top: 12px; font-size: 16px; }
        .total-label { color: #6b7280; }
        .total-value { font-weight: bold; color: #1f2937; }
        .total-row.grand .total-value { color: {{ $branding?->primary_color ?? '#3b82f6' }}; font-size: 18px; }
        .bank-section { margin-top: 25px; padding: 20px; background: linear-gradient(135deg, rgba(59, 130, 246, 0.1), rgba(139, 92, 246, 0.1)); border-radius: 8px; border-left: 4px solid {{ $branding?->primary_color ?? '#3b82f6' }}; }
        .bank-title { font-size: 11px; font-weight: bold; color: {{ $branding?->primary_color ?? '#3b82f6' }}; text-transform: uppercase; margin-bottom: 8px; }
        .footer { text-align: center; padding: 20px; color: #9ca3af; font-size: 10px; border-top: 1px solid #e5e7eb; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <table style="border: none; width: 100%;"><tr>
                <td style="border: none; padding: 0;">
                    @if($branding?->logo_url)
                    <img src="{{ $branding->logo_url }}" alt="Logo" style="max-height: 50px;">
                    @else
                    <div class="logo">{{ $branding?->company_name ?? 'BillSaaS' }}</div>
                    @endif
                </td>
                <td style="border: none; padding: 0; text-align: right;">
                    <div class="invoice-title">{{ isset($isProposal) && $isProposal ? 'Komercinis Pasiūlymas' : 'Sąskaita Faktūra' }}</div>
                    <div class="invoice-number">{{ $invoice->number }}</div>
                </td>
            </tr></table>
        </div>

        <div class="body">
            <div class="parties">
                <div class="party">
                    <div class="party-label">Tiekėjas</div>
                    <div class="party-name">{{ $branding?->company_name ?? $invoice->user->name }}</div>
                    <div class="party-details">
                        @if($branding?->company_code)Įm. kodas: {{ $branding->company_code }}<br>@endif
                        @if($branding?->vat_code)PVM: {{ $branding->vat_code }}<br>@endif
                        @if($branding?->company_address){{ $branding->company_address }}<br>@endif
                        @if($branding?->email){{ $branding->email }}@endif
                    </div>
                </div>
                <div class="party">
                    <div class="party-label">Gavėjas</div>
                    <div class="party-name">{{ $invoice->client->display_name }}</div>
                    <div class="party-details">
                        @if($invoice->client->company_code)Įm. kodas: {{ $invoice->client->company_code }}<br>@endif
                        @if($invoice->client->vat_code)PVM: {{ $invoice->client->vat_code }}<br>@endif
                        @if($invoice->client->address){{ $invoice->client->address }}<br>@endif
                        @if($invoice->client->email){{ $invoice->client->email }}@endif
                    </div>
                </div>
            </div>

            <div class="dates-row">
                <div class="date-box">
                    <div class="date-label">Išrašyta</div>
                    <div class="date-value">{{ $invoice->issue_date->format('Y-m-d') }}</div>
                </div>
                <div class="date-box">
                    <div class="date-label">Apmokėti iki</div>
                    <div class="date-value">{{ $invoice->due_date->format('Y-m-d') }}</div>
                </div>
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
                <div class="totals-box">
                    <div class="total-row"><span class="total-label">Suma be PVM:</span><span class="total-value">€{{ number_format($invoice->subtotal, 2) }}</span></div>
                    <div class="total-row"><span class="total-label">PVM ({{ $invoice->tax_rate }}%):</span><span class="total-value">€{{ number_format($invoice->tax_amount, 2) }}</span></div>
                    <div class="total-row grand"><span class="total-label">Viso:</span><span class="total-value">€{{ number_format($invoice->total, 2) }}</span></div>
                </div>
            </div>

            @if($branding?->bank_name || $branding?->bank_account)
            <div class="bank-section">
                <div class="bank-title">Mokėjimo duomenys</div>
                @if($branding->bank_name)<strong>Bankas:</strong> {{ $branding->bank_name }}<br>@endif
                @if($branding->bank_account)<strong>Sąskaita:</strong> {{ $branding->bank_account }}@endif
            </div>
            @endif
        </div>

        <div class="footer">Sugeneruota su BillSaaS • {{ now()->format('Y-m-d') }}</div>
    </div>
</body>
</html>
