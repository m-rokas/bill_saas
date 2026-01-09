<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
</head>

<body
    style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;">
    <div
        style="background: linear-gradient(135deg, #8b5cf6, #d946ef); padding: 30px; border-radius: 16px 16px 0 0; text-align: center;">
        <h1 style="color: white; margin: 0; font-size: 24px;">{{ $branding?->company_name ?? 'BillSaaS' }}</h1>
    </div>

    <div style="background: #f8fafc; padding: 30px; border: 1px solid #e2e8f0; border-top: none;">
        <h2 style="color: #1e293b; margin-top: 0;">Sveiki,</h2>

        <p>Jums išrašyta nauja sąskaita faktūra:</p>

        <div style="background: white; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px; margin: 20px 0;">
            <table style="width: 100%;">
                <tr>
                    <td style="padding: 8px 0; color: #64748b;">Sąskaitos numeris:</td>
                    <td style="padding: 8px 0; text-align: right; font-weight: bold;">{{ $invoice->number }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: #64748b;">Išrašymo data:</td>
                    <td style="padding: 8px 0; text-align: right;">{{ $invoice->issue_date->format('Y-m-d') }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: #64748b;">Apmokėti iki:</td>
                    <td style="padding: 8px 0; text-align: right;">{{ $invoice->due_date->format('Y-m-d') }}</td>
                </tr>
                <tr style="border-top: 2px solid #e2e8f0;">
                    <td style="padding: 15px 0 8px; color: #1e293b; font-weight: bold; font-size: 18px;">Suma:</td>
                    <td
                        style="padding: 15px 0 8px; text-align: right; font-weight: bold; font-size: 18px; color: #8b5cf6;">
                        €{{ number_format($invoice->total, 2) }}</td>
                </tr>
            </table>
        </div>

        <p>Sąskaitą galite peržiūrėti ir atsisiųsti paspaudę žemiau esantį mygtuką:</p>

        <div style="text-align: center; margin: 30px 0;">
            <a href="{{ route('portal.invoice', $invoice->uuid) }}"
                style="display: inline-block; background: linear-gradient(135deg, #8b5cf6, #d946ef); color: white; padding: 14px 28px; text-decoration: none; border-radius: 10px; font-weight: bold;">
                Peržiūrėti sąskaitą
            </a>
        </div>

        @if($branding?->bank_name || $branding?->bank_account)
            <div
                style="background: #eff6ff; border-left: 4px solid #8b5cf6; padding: 15px; border-radius: 0 8px 8px 0; margin: 20px 0;">
                <p style="margin: 0; font-weight: bold; color: #1e293b;">Mokėjimo duomenys:</p>
                @if($branding->bank_name)
                <p style="margin: 5px 0 0; color: #64748b;">Bankas: {{ $branding->bank_name }}</p>@endif
                @if($branding->bank_account)
                <p style="margin: 5px 0 0; color: #64748b;">Sąskaita: {{ $branding->bank_account }}</p>@endif
            </div>
        @endif

        <p style="color: #64748b; margin-top: 30px;">Jei turite klausimų, susisiekite su mumis:
            {{ $branding?->email ?? '' }}</p>
    </div>

    <div style="background: #1e293b; padding: 20px; border-radius: 0 0 16px 16px; text-align: center;">
        <p style="color: #94a3b8; margin: 0; font-size: 12px;">
            {{ $branding?->company_name ?? 'BillSaaS' }}
            @if($branding?->company_address)<br>{{ $branding->company_address }}@endif
        </p>
    </div>
</body>

</html>