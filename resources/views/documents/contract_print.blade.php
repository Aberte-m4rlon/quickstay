<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rental Contract {{ $contract->contract_number }} — QuickStay</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body { font-family: Inter, system-ui, sans-serif; background: #FAF8F3; color: #242321; margin: 0; padding: 24px; line-height: 1.55; overflow-x: hidden; }
        .sheet { max-width: 780px; width: 100%; margin: 0 auto; background: #FFF; border: 1px solid #E8E0D5; border-radius: 16px; padding: 36px; overflow-wrap: anywhere; }
        .doc-header { display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; border-bottom: 2px solid #C99642; padding-bottom: 14px; flex-wrap: wrap; }
        h1 { font-size: 20px; margin: 0 0 4px; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin: 18px 0; font-size: 13px; }
        .card { background: #FAF8F3; border: 1px solid #E8E0D5; border-radius: 10px; padding: 12px 14px; min-width: 0; }
        .actions { max-width: 780px; width: 100%; margin: 0 auto 14px; display: flex; justify-content: flex-end; gap: 8px; }
        .btn { padding: 8px 18px; border-radius: 999px; background: #242321; color: #FAF8F3; font-size: 12px; font-weight: 700; border: none; cursor: pointer; }
        @media (max-width: 640px) { body { padding: 12px; } .sheet { padding: 18px; border-radius: 12px; } .grid { grid-template-columns: 1fr; } h1 { font-size: 17px; } }
        @media print { .actions { display: none; } body { background: #FFF; padding: 0; } .sheet { border: none; padding: 10px; } }
    </style>
</head>
<body>
    <div class="actions"><button type="button" onclick="window.print()" class="btn">Print / Save Contract PDF</button></div>
    <div class="sheet">
        <div class="doc-header">
            <div>
                <h1>BOARDING HOUSE RENTAL AGREEMENT</h1>
                <div style="font-size:12px;color:#77736B;">QuickStay Mindoro Verified Tenancy Record</div>
            </div>
            <div style="text-align:right;font-size:12px;">
                <strong style="font-family:monospace;">{{ $contract->contract_number }}</strong><br>
                Status: <strong style="text-transform:uppercase;">{{ str_replace('_', ' ', $contract->status) }}</strong>
            </div>
        </div>

        <div class="grid">
            <div class="card">
                <div style="font-size:10px;font-weight:700;text-transform:uppercase;color:#77736B;">Boarding House Owner / Landlord</div>
                <strong>{{ $contract->owner?->name }}</strong><br>
                <span style="font-size:12px;">{{ $contract->owner?->email }} &bull; {{ $contract->owner?->phone }}</span>
            </div>
            <div class="card">
                <div style="font-size:10px;font-weight:700;text-transform:uppercase;color:#77736B;">Tenant / Boarder</div>
                <strong>{{ $contract->tenant?->name }}</strong><br>
                <span style="font-size:12px;">{{ $contract->tenant?->email }} &bull; {{ $contract->tenant?->phone }}</span>
            </div>
            <div class="card">
                <div style="font-size:10px;font-weight:700;text-transform:uppercase;color:#77736B;">Premises &amp; Assigned Bedspace</div>
                <strong>{{ $contract->property?->title }}</strong><br>
                <span style="font-size:12px;">{{ $contract->property?->address }}</span><br>
                <span style="font-size:12px;font-weight:700;">{{ $contract->room?->room_number }} {{ $contract->bedspace ? '• ' . $contract->bedspace->bed_code : '' }}</span>
            </div>
            <div class="card">
                <div style="font-size:10px;font-weight:700;text-transform:uppercase;color:#77736B;">Contract Financials &amp; Schedule</div>
                <div>Monthly Rent: <strong>₱{{ number_format((float) $contract->monthly_rent, 2) }}</strong> ({{ ucfirst($contract->billing_frequency ?? 'monthly') }})</div>
                <div>Security Deposit: <strong>₱{{ number_format((float) $contract->security_deposit, 2) }}</strong> | Advance: <strong>₱{{ number_format((float) $contract->advance_payment, 2) }}</strong></div>
                <div>Term: {{ $contract->start_date?->format('M d, Y') }} &ndash; {{ $contract->end_date?->format('M d, Y') }} (Due Day {{ $contract->due_day }})</div>
            </div>
        </div>

        <div style="margin-top:16px;font-size:13px;">
            <strong>Utilities &amp; Billing Policy:</strong>
            <p style="margin-top:4px;color:#45423E;">{{ $contract->utilities_terms ?: 'Standard boarding house utilities agreement applies.' }}</p>
            <strong>House Rules &amp; Agreements:</strong>
            <p style="margin-top:4px;color:#45423E;">{{ $contract->house_rules_snapshot ?: 'Maintain cleanliness, quiet hours, and visitor curfews.' }}</p>
            @if($contract->additional_agreements)
                <strong>Additional Terms:</strong>
                <p style="margin-top:4px;color:#45423E;">{{ $contract->additional_agreements }}</p>
            @endif
            @if($contract->move_out_settlement_notes)
                <div class="card" style="margin-top:14px;">
                    <strong>Move-Out Settlement Note:</strong> {{ $contract->move_out_settlement_notes }}
                </div>
            @endif
        </div>

        <div class="grid" style="margin-top:42px;">
            <div>
                <div style="border-top:1px solid #242321;padding-top:6px;font-size:12px;"><strong>{{ $contract->owner?->name }}</strong><br>Boarding House Owner / Authorized Representative</div>
            </div>
            <div>
                <div style="border-top:1px solid #242321;padding-top:6px;font-size:12px;"><strong>{{ $contract->tenant?->name }}</strong><br>Boarder / Tenant Signature</div>
            </div>
        </div>
    </div>
</body>
</html>
