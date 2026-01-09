<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
</head>

<body
    style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;">
    <div
        style="background: {{ $reminderType === 'overdue' ? 'linear-gradient(135deg, #dc2626, #ea580c)' : 'linear-gradient(135deg, #f59e0b, #eab308)' }}; padding: 25px; border-radius: 16px 16px 0 0; text-align: center;">
        <h1 style="color: white; margin: 0; font-size: 20px;">
            @if($reminderType === 'overdue')
                ⚠️ Sąskaita vėluoja
            @else
                ⏰ Priminimas apie apmokėjimą
            @endif
        </h1>
    </div>

    <div style="background: #f8fafc; padding: 30px; border: 1px solid #e2e8f0; border-top: none;">
        <p style="font-size: 16px;">Sveiki,</p>

        @if($reminderType === 'overdue')
            <p>Norime priminti, kad sąskaita <strong>{{ $invoice->number }}</strong> vis dar neapmokėta. Apmokėjimo terminas
                buvo <strong>{{ $invoice->due_date->format('Y-m-d') }}</strong>.</p>
        @else
            <p>Primename, kad sąskaitą <strong>{{ $invoice->number }}</strong> reikia apmokėti iki
                <strong>{{ $invoice->due_date->format('Y-m-d') }}</strong>.</p>
        @endif

        <div style="background: white; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px; margin: 20px 0;">
            <table style="width: 100%;">
                <tr>
                    <td style="padding: 8px 0; color: #64748b;">Sąskaitos numeris:</td>
                    <td style="padding: 8px 0; text-align: right; font-weight: bold;">{{ $invoice->number }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: #64748b;">Išrašyta:</td>
                    <td style="padding: 8px 0; text-align: right;">{{ $invoice->issue_date->format('Y-m-d') }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: #64748b;">Apmokėti iki:</td>
                    <td
                        style="padding: 8px 0; text-align: right; {{ $reminderType === 'overdue' ? 'color: #dc2626; font-weight: bold;' : '' }}">
                        {{ $invoice->due_date->format('Y-m-d') }}</td>
                </tr>
                @if($reminderType === 'overdue')
                    <tr>
                        <td style="padding: 8px 0; color: #dc2626; font-weight: bold;">Vėluoja dienų:</td>
                        <td style="padding: 8px 0; text-align: right; color: #dc2626; font-weight: bold;">
                            {{ now()->diffInDays($invoice->due_date) }}</td>
                    </tr>
                @endif
                <tr style="border-top: 2px solid #e2e8f0;">
                    <td style="padding: 15px 0 8px; color: #1e293b; font-weight: bold; font-size: 18px;">Suma:</td>
                    <td
                        style="padding: 15px 0 8px; text-align: right; font-weight: bold; font-size: 18px; color: {{ $reminderType === 'overdue' ? '#dc2626' : '#f59e0b' }};">
                        €{{ number_format($invoice->total, 2) }}</td>
                </tr>
            </table>
        </div>

        <div style="text-align: center; margin: 30px 0;">
            <a href="{{ route('portal.invoice', $invoice->uuid) }}"
                style="display: inline-block; background: {{ $reminderType === 'overdue' ? 'linear-gradient(135deg, #dc2626, #ea580c)' : 'linear-gradient(135deg, #f59e0b, #eab308)' }}; color: white; padding: 14px 28px; text-decoration: none; border-radius: 10px; font-weight: bold;">
                Peržiūrėti sąskaitą
            </a>
        </div>

        @if($branding?->bank_name || $branding?->bank_account)
            <div
                style="background: #eff6ff; border-left: 4px solid {{ $reminderType === 'overdue' ? '#dc2626' : '#f59e0b' }}; padding: 15px; border-radius: 0 8px 8px 0; margin: 20px 0;">
                <p style="margin: 0; font-weight: bold; color: #1e293b;">Mokėjimo duomenys:</p>
                @if($branding->bank_name)
                <p style="margin: 5px 0 0; color: #64748b;">Bankas: {{ $branding->bank_name }}</p>@endif
                @if($branding->bank_account)
                <p style="margin: 5px 0 0; color: #64748b;">Sąskaita: {{ $branding->bank_account }}</p>@endif
            </div>
        @endif

        <p style="color: #64748b; margin-top: 30px; font-size: 14px;">
            Jei jau apmokėjote šią sąskaitą, galite nekreipti dėmesio į šį laišką.<br>
            Kilus klausimams susisiekite: {{ $branding?->email ?? '' }}
        </p>
    </div>

    <div style="background: #1e293b; padding: 20px; border-radius: 0 0 16px 16px; text-align: center;">
        <p style="color: #94a3b8; margin: 0; font-size: 12px;">{{ $branding?->company_name ?? 'BillSaaS' }}</p>
    </div>
</body>

</html>