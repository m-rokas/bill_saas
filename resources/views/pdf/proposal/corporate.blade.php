<!DOCTYPE html>
<html lang="lt">
<head>
    <meta charset="UTF-8">
    <title>Pasiūlymas {{ $proposal->number }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1f2937; }
        .container { padding: 30px; }
        .header { display: flex; justify-content: space-between; margin-bottom: 40px; padding-bottom: 20px; border-bottom: 1px solid #d1d5db; }
        .company-info { max-width: 300px; }
        .company-name { font-size: 18px; font-weight: bold; color: #111827; margin-bottom: 10px; }
        .company-details { font-size: 10px; color: #6b7280; line-height: 1.6; }
        .proposal-box { text-align: right; }
        .proposal-label { font-size: 28px; font-weight: bold; color: #7c3aed; letter-spacing: 2px; }
        .proposal-number { font-size: 13px; color: #6b7280; margin-top: 8px; }
        .proposal-validity { margin-top: 15px; font-size: 11px; background: #fef3c7; padding: 8px 12px; border-radius: 4px; display: inline-block; }
        .proposal-validity span:first-child { color: #92400e; }
        .proposal-validity span:last-child { font-weight: bold; color: #78350f; margin-left: 10px; }
        .proposal-title-section { background: #f5f3ff; border-left: 4px solid #7c3aed; padding: 20px; margin-bottom: 30px; }
        .proposal-title { font-size: 16px; font-weight: bold; color: #5b21b6; }
        .client-section { background: #faf5ff; border-left: 4px solid #7c3aed; padding: 20px; margin-bottom: 30px; }
        .section-label { font-size: 10px; color: #7c3aed; font-weight: bold; text-transform: uppercase; margin-bottom: 8px; }
        .client-name { font-size: 14px; font-weight: bold; margin-bottom: 5px; }
        .client-details { font-size: 11px; color: #4b5563; }
        table { width: 100%; margin-bottom: 30px; border-collapse: collapse; }
        thead { background: #5b21b6; }
        th { color: white; padding: 12px; text-align: left; font-size: 10px; text-transform: uppercase; }
        th:last-child { text-align: right; }
        tbody tr { border-bottom: 1px solid #e5e7eb; }
        tbody tr:nth-child(even) { background: #faf5ff; }
        td { padding: 12px; }
        td:nth-child(2), td:nth-child(3), td:last-child { text-align: right; }
        .totals-section { display: flex; justify-content: flex-end; }
        .totals-box { width: 280px; }
        .total-row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #e5e7eb; }
        .total-row:last-child { border-bottom: none; background: #7c3aed; color: white; margin-top: 10px; padding: 15px; font-size: 14px; font-weight: bold; }
        .notes-section { margin-top: 30px; padding: 15px; border: 1px solid #e5e7eb; border-radius: 4px; }
        .notes-title { font-size: 10px; color: #9ca3af; text-transform: uppercase; margin-bottom: 8px; }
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
                <div class="company-name">{{ $branding?->company_name ?? $proposal->user->name }}</div>
                <div class="company-details">
                    @if($branding?->company_address){{ $branding->company_address }}<br>@endif
                    @if($branding?->company_code)Įm. kodas: {{ $branding->company_code }}<br>@endif
                    @if($branding?->vat_code)PVM kodas: {{ $branding->vat_code }}<br>@endif
                    @if($branding?->phone)Tel: {{ $branding->phone }}<br>@endif
                    @if($branding?->email){{ $branding->email }}@endif
                </div>
            </div>
            <div class="proposal-box">
                <div class="proposal-label">PASIŪLYMAS</div>
                <div class="proposal-number">{{ $proposal->number }}</div>
                @if($proposal->valid_until)
                <div class="proposal-validity">
                    <span>Galioja iki:</span><span>{{ $proposal->valid_until->format('Y-m-d') }}</span>
                </div>
                @endif
            </div>
        </div>

        <div class="proposal-title-section">
            <div class="proposal-title">{{ $proposal->title }}</div>
        </div>

        <div class="client-section">
            <div class="section-label">Klientas</div>
            <div class="client-name">{{ $proposal->client->display_name }}</div>
            <div class="client-details">
                @if($proposal->client->company_code)Įm. kodas: {{ $proposal->client->company_code }} @endif
                @if($proposal->client->vat_code)• PVM: {{ $proposal->client->vat_code }}@endif
                @if($proposal->client->address)<br>{{ $proposal->client->address }}@endif
            </div>
        </div>

        <table>
            <thead><tr><th>Aprašymas</th><th>Kiekis</th><th>Vnt. kaina</th><th>Suma</th></tr></thead>
            <tbody>
                @foreach($proposal->lineItems as $item)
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
                <div class="total-row"><span>Suma be PVM:</span><span>€{{ number_format($proposal->subtotal, 2) }}</span></div>
                <div class="total-row"><span>PVM ({{ $proposal->tax_rate }}%)</span><span>€{{ number_format($proposal->tax_amount, 2) }}</span></div>
                <div class="total-row"><span>VISO:</span><span>€{{ number_format($proposal->total, 2) }}</span></div>
            </div>
        </div>

        @if($proposal->notes)
        <div class="notes-section">
            <div class="notes-title">Pastabos</div>
            {{ $proposal->notes }}
        </div>
        @endif

        <div class="footer">Ačiū už susidomėjimą! • {{ $branding?->company_name ?? 'BillSaaS' }}</div>
    </div>
</body>
</html>
