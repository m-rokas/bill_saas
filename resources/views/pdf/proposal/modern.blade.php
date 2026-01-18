<!DOCTYPE html>
<html lang="lt">
<head>
    <meta charset="UTF-8">
    <title>Pasiūlymas {{ $proposal->number }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1f2937; line-height: 1.4; background: #f8fafc; }
        .container { max-width: 800px; margin: 0 auto; background: white; }
        .header { background: linear-gradient(135deg, {{ $branding?->primary_color ?? '#8b5cf6' }}, {{ $branding?->accent_color ?? '#d946ef' }}); color: white; padding: 30px; }
        .header-content { display: flex; justify-content: space-between; align-items: center; }
        .logo { font-size: 24px; font-weight: bold; }
        .proposal-info { text-align: right; }
        .proposal-title { font-size: 12px; opacity: 0.9; text-transform: uppercase; letter-spacing: 1px; }
        .proposal-number { font-size: 20px; font-weight: bold; margin-top: 5px; }
        .body { padding: 30px; }
        .proposal-name { font-size: 18px; font-weight: bold; color: #1f2937; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 2px solid #e5e7eb; }
        .parties { display: flex; justify-content: space-between; margin-bottom: 30px; padding-bottom: 20px; border-bottom: 2px solid #e5e7eb; }
        .party { width: 45%; }
        .party-label { font-size: 10px; color: {{ $branding?->primary_color ?? '#8b5cf6' }}; text-transform: uppercase; font-weight: bold; letter-spacing: 0.5px; margin-bottom: 8px; }
        .party-name { font-size: 15px; font-weight: bold; color: #1f2937; margin-bottom: 5px; }
        .party-details { color: #6b7280; font-size: 11px; line-height: 1.6; }
        .validity-row { display: flex; gap: 30px; margin-bottom: 25px; }
        .validity-box { background: #fef3c7; padding: 12px 20px; border-radius: 8px; border-left: 4px solid #f59e0b; }
        .validity-label { font-size: 10px; color: #92400e; text-transform: uppercase; }
        .validity-value { font-size: 14px; font-weight: bold; color: #78350f; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 25px; }
        th { background: {{ $branding?->primary_color ?? '#8b5cf6' }}; color: white; padding: 12px; text-align: left; font-size: 10px; text-transform: uppercase; letter-spacing: 0.5px; }
        th:last-child { text-align: right; }
        td { padding: 14px 12px; border-bottom: 1px solid #e5e7eb; }
        td:nth-child(2), td:nth-child(3), td:last-child { text-align: right; }
        td:last-child { font-weight: bold; color: {{ $branding?->primary_color ?? '#8b5cf6' }}; }
        .totals { display: flex; justify-content: flex-end; }
        .totals-box { width: 280px; background: #f8fafc; border-radius: 8px; padding: 15px; }
        .total-row { display: flex; justify-content: space-between; padding: 8px 0; }
        .total-row.grand { border-top: 2px solid {{ $branding?->primary_color ?? '#8b5cf6' }}; margin-top: 8px; padding-top: 12px; font-size: 16px; }
        .total-label { color: #6b7280; }
        .total-value { font-weight: bold; color: #1f2937; }
        .total-row.grand .total-value { color: {{ $branding?->primary_color ?? '#8b5cf6' }}; font-size: 18px; }
        .notes-section { margin-top: 25px; padding: 20px; background: linear-gradient(135deg, rgba(139, 92, 246, 0.1), rgba(217, 70, 239, 0.1)); border-radius: 8px; border-left: 4px solid {{ $branding?->primary_color ?? '#8b5cf6' }}; }
        .notes-title { font-size: 11px; font-weight: bold; color: {{ $branding?->primary_color ?? '#8b5cf6' }}; text-transform: uppercase; margin-bottom: 8px; }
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
                    <div class="proposal-title">Komercinis Pasiūlymas</div>
                    <div class="proposal-number">{{ $proposal->number }}</div>
                </td>
            </tr></table>
        </div>

        <div class="body">
            <div class="proposal-name">{{ $proposal->title }}</div>

            <div class="parties">
                <div class="party">
                    <div class="party-label">Tiekėjas</div>
                    <div class="party-name">{{ $branding?->company_name ?? $proposal->user->name }}</div>
                    <div class="party-details">
                        @if($branding?->company_code)Įm. kodas: {{ $branding->company_code }}<br>@endif
                        @if($branding?->vat_code)PVM: {{ $branding->vat_code }}<br>@endif
                        @if($branding?->company_address){{ $branding->company_address }}<br>@endif
                        @if($branding?->email){{ $branding->email }}@endif
                    </div>
                </div>
                <div class="party">
                    <div class="party-label">Klientas</div>
                    <div class="party-name">{{ $proposal->client->display_name }}</div>
                    <div class="party-details">
                        @if($proposal->client->company_code)Įm. kodas: {{ $proposal->client->company_code }}<br>@endif
                        @if($proposal->client->vat_code)PVM: {{ $proposal->client->vat_code }}<br>@endif
                        @if($proposal->client->address){{ $proposal->client->address }}<br>@endif
                        @if($proposal->client->email){{ $proposal->client->email }}@endif
                    </div>
                </div>
            </div>

            @if($proposal->valid_until)
            <div class="validity-row">
                <div class="validity-box">
                    <div class="validity-label">Pasiūlymas galioja iki</div>
                    <div class="validity-value">{{ $proposal->valid_until->format('Y-m-d') }}</div>
                </div>
            </div>
            @endif

            <table>
                <thead><tr><th>Aprašymas</th><th>Kiekis</th><th>Kaina</th><th>Suma</th></tr></thead>
                <tbody>
                    @foreach($proposal->lineItems as $item)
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
                    <div class="total-row"><span class="total-label">Suma be PVM:</span><span class="total-value">€{{ number_format($proposal->subtotal, 2) }}</span></div>
                    <div class="total-row"><span class="total-label">PVM ({{ $proposal->tax_rate }}%):</span><span class="total-value">€{{ number_format($proposal->tax_amount, 2) }}</span></div>
                    <div class="total-row grand"><span class="total-label">Viso:</span><span class="total-value">€{{ number_format($proposal->total, 2) }}</span></div>
                </div>
            </div>

            @if($proposal->notes)
            <div class="notes-section">
                <div class="notes-title">Pastabos</div>
                {{ $proposal->notes }}
            </div>
            @endif
        </div>

        <div class="footer">Sugeneruota su BillSaaS • {{ now()->format('Y-m-d') }}</div>
    </div>
</body>
</html>
