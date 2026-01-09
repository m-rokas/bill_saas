<!DOCTYPE html>
<html lang="lt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sąskaita {{ $invoice->number }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1f2937; line-height: 1.5; }
        .container { padding: 40px; }
        .header { display: flex; justify-content: space-between; margin-bottom: 40px; }
        .logo { font-size: 24px; font-weight: bold; color: {{ $branding?->primary_color ?? '#8b5cf6' }}; }
        .invoice-title { font-size: 28px; font-weight: bold; color: #111827; }
        .invoice-number { color: #6b7280; margin-top: 5px; }
        .parties { display: flex; justify-content: space-between; margin-bottom: 40px; }
        .party { width: 48%; }
        .party-title { font-size: 10px; font-weight: bold; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 10px; }
        .party-name { font-size: 16px; font-weight: bold; color: #111827; margin-bottom: 5px; }
        .party-details { color: #4b5563; }
        .dates { text-align: right; }
        .date-row { margin-bottom: 8px; }
        .date-label { color: #6b7280; font-size: 10px; }
        .date-value { font-weight: bold; color: #111827; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        th { background: #f3f4f6; padding: 12px; text-align: left; font-size: 10px; font-weight: bold; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px; border-bottom: 2px solid #e5e7eb; }
        th:last-child { text-align: right; }
        td { padding: 15px 12px; border-bottom: 1px solid #e5e7eb; }
        td:nth-child(2), td:nth-child(3), td:last-child { text-align: right; }
        td:last-child { font-weight: bold; }
        .totals { width: 300px; margin-left: auto; }
        .total-row { display: flex; justify-content: space-between; padding: 8px 0; }
        .total-label { color: #6b7280; }
        .total-value { font-weight: bold; }
        .grand-total { border-top: 2px solid #e5e7eb; margin-top: 10px; padding-top: 15px; font-size: 18px; }
        .grand-total .total-value { color: {{ $branding?->primary_color ?? '#8b5cf6' }}; }
        .notes { margin-top: 40px; padding: 20px; background: #f9fafb; border-radius: 8px; }
        .notes-title { font-size: 10px; font-weight: bold; color: #6b7280; text-transform: uppercase; margin-bottom: 10px; }
        .footer { margin-top: 60px; padding-top: 20px; border-top: 1px solid #e5e7eb; text-align: center; color: #9ca3af; font-size: 10px; }
        .bank-info { margin-top: 40px; padding: 20px; background: #f0f9ff; border-radius: 8px; border-left: 4px solid {{ $branding?->primary_color ?? '#8b5cf6' }}; }
        .bank-title { font-size: 10px; font-weight: bold; color: #6b7280; text-transform: uppercase; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div>
                @if($branding?->logo_url)
                <img src="{{ $branding->logo_url }}" alt="Logo" style="max-height: 60px; max-width: 200px;">
                @else
                <div class="logo">{{ $branding?->company_name ?? 'BillSaaS' }}</div>
                @endif
            </div>
            <div style="text-align: right;">
                <div class="invoice-title">SĄSKAITA FAKTŪRA</div>
                <div class="invoice-number">Nr. {{ $invoice->number }}</div>
            </div>
        </div>

        <!-- Parties -->
        <div class="parties">
            <div class="party">
                <div class="party-title">Tiekėjas</div>
                <div class="party-name">{{ $branding?->company_name ?? $invoice->user->name }}</div>
                <div class="party-details">
                    @if($branding?->company_code)Įm. kodas: {{ $branding->company_code }}<br>@endif
                    @if($branding?->vat_code)PVM kodas: {{ $branding->vat_code }}<br>@endif
                    @if($branding?->company_address){{ $branding->company_address }}<br>@endif
                    @if($branding?->email){{ $branding->email }}<br>@endif
                    @if($branding?->phone){{ $branding->phone }}@endif
                </div>
            </div>
            <div class="party">
                <div class="party-title">Gavėjas</div>
                <div class="party-name">{{ $invoice->client->display_name }}</div>
                <div class="party-details">
                    @if($invoice->client->company_code)Įm. kodas: {{ $invoice->client->company_code }}<br>@endif
                    @if($invoice->client->vat_code)PVM kodas: {{ $invoice->client->vat_code }}<br>@endif
                    @if($invoice->client->address){{ $invoice->client->address }}<br>@endif
                    @if($invoice->client->email){{ $invoice->client->email }}@endif
                </div>
            </div>
        </div>

        <!-- Dates -->
        <div style="margin-bottom: 30px;">
            <table style="width: auto; margin-bottom: 0;">
                <tr>
                    <td style="border: none; padding: 5px 30px 5px 0;">
                        <span class="date-label">Išrašymo data:</span>
                        <span class="date-value">{{ $invoice->issue_date->format('Y-m-d') }}</span>
                    </td>
                    <td style="border: none; padding: 5px 0;">
                        <span class="date-label">Apmokėti iki:</span>
                        <span class="date-value">{{ $invoice->due_date->format('Y-m-d') }}</span>
                    </td>
                </tr>
            </table>
        </div>

        <!-- Line Items -->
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

        <!-- Totals -->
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

        <!-- Bank Info -->
        @if($branding?->bank_name || $branding?->bank_account)
        <div class="bank-info">
            <div class="bank-title">Mokėjimo duomenys</div>
            @if($branding->bank_name)<strong>Bankas:</strong> {{ $branding->bank_name }}<br>@endif
            @if($branding->bank_account)<strong>Sąskaita:</strong> {{ $branding->bank_account }}@endif
        </div>
        @endif

        <!-- Notes -->
        @if($invoice->notes)
        <div class="notes">
            <div class="notes-title">Pastabos</div>
            {{ $invoice->notes }}
        </div>
        @endif

        <!-- Footer -->
        <div class="footer">
            Sugeneruota su BillSaaS • {{ now()->format('Y-m-d H:i') }}
        </div>
    </div>
</body>
</html>
