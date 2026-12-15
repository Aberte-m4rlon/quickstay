<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Invoice {{ $invoice->invoice_number }} — QuickStay</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body { font-family: Inter, system-ui, sans-serif; background: #FAF8F3; color: #242321; margin: 0; padding: 24px; overflow-x: hidden; }
        .sheet { max-width: 780px; width: 100%; margin: 0 auto; background: #FFF; border: 1px solid #E8E0D5; border-radius: 16px; padding: 32px; overflow-wrap: anywhere; }
        .top { display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; flex-wrap: wrap; border-bottom: 2px solid #E8E0D5; padding-bottom: 18px; margin-bottom: 22px; }
        .brand { font-size: 20px; font-weight: 800; letter-spacing: -0.02em; }
        .brand span { color: #C99642; }
        .meta { text-align: right; font-size: 12px; color: #77736B; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; margin-bottom: 22px; font-size: 13px; }
        .box { background: #FAF8F3; border: 1px solid #E8E0D5; border-radius: 10px; padding: 14px; min-width: 0; }
        .label { font-size: 10px; text-transform: uppercase; letter-spacing: 0.08em; color: #77736B; font-weight: 700; margin-bottom: 4px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 18px; font-size: 13px; }
        th { text-align: left; font-size: 11px; text-transform: uppercase; color: #77736B; border-bottom: 1px solid #E8E0D5; padding: 8px 6px; }
        td { padding: 10px 6px; border-bottom: 1px solid #F3EEE5; }
        .num { text-align: right; font-family: monospace; font-weight: 700; white-space: nowrap; }
        .totals { width: 100%; max-width: 320px; margin-left: auto; font-size: 13px; }
        .totals div { display: flex; justify-content: space-between; padding: 6px 0; border-bottom: 1px solid #F3EEE5; }
        .totals .grand { font-size: 16px; font-weight: 800; border-top: 2px solid #242321; border-bottom: none; padding-top: 10px; }
        .actions { max-width: 780px; width: 100%; margin: 0 auto 14px; display: flex; justify-content: flex-end; gap: 10px; }
        .btn { padding: 8px 18px; border-radius: 999px; border: 1px solid #E8E0D5; background: #242321; color: #FAF8F3; font-size: 12px; font-weight: 700; cursor: pointer; text-decoration: none; }
        @media (max-width: 640px) { body { padding: 12px; } .sheet { padding: 18px; border-radius: 12px; } .grid { grid-template-columns: 1fr; } .meta { text-align: left; } .totals { max-width: 100%; } }
        @media print { .actions { display: none; } body { background: #FFF; padding: 0; } .sheet { border: none; padding: 10px; } }
    </style>
</head>
<body>
    <div class="actions">
        <button type="button" onclick="window.print()" class="btn">Print / Download PDF</button>
    </div>

    <div class="sheet">
        <div class="top">
            <div>
                <div class="brand">QUICKSTAY <span>MINDORO</span></div>
                <div style="font-size:12px;color:#77736B;margin-top:4px;">Official Boarding House Rent Statement</div>
            </div>
            <div class="meta">
                <div style="font-size:15px;font-weight:800;color:#242321;font-family:monospace;">{{ $invoice->invoice_number }}</div>
                <div>Period: {{ $invoice->billing_period }}</div>
                <div>Due Date: <strong>{{ $invoice->due_date?->format('M d, Y') }} (PHT)</strong></div>
                <div>Status: <strong style="text-transform:uppercase;">{{ str_replace('_', ' ', $invoice->status) }}</strong></div>
            </div>
        </div>

        <div class="grid">
            <div class="box">
                <div class="label">Billed To (Tenant)</div>
                <div style="font-weight:700;">{{ $invoice->tenant?->name }}</div>
                <div style="font-size:12px;color:#77736B;">{{ $invoice->tenant?->email }}</div>
                @if($invoice->tenant?->phone)
                    <div style="font-size:12px;color:#77736B;">{{ $invoice->tenant->phone }}</div>
                @endif
            </div>
            <div class="box">
                <div class="label">Boarding House &amp; Unit</div>
                <div style="font-weight:700;">{{ $invoice->property?->title }}</div>
                <div style="font-size:12px;color:#77736B;">{{ $invoice->property?->address }}</div>
                <div style="font-size:12px;color:#242321;margin-top:2px;">{{ $invoice->room?->room_number }} {{ $invoice->bedspace ? '• ' . $invoice->bedspace->bed_code : '' }}</div>
            </div>
        </div>

        <div style="width:100%;overflow-x:auto;">
        <table>
            <thead>
                <tr><th>Description</th><th>Category</th><th class="num">Amount (PHP)</th></tr>
            </thead>
            <tbody>
                @forelse($invoice->items as $item)
                    <tr>
                        <td>{{ $item->description }}</td>
                        <td>{{ $item->categoryLabel() }}</td>
                        <td class="num">{{ in_array($item->category, ['discount', 'advance_credit']) ? '-' : '' }}₱{{ number_format((float) $item->amount, 2) }}</td>
                    </tr>
                @empty
                    <tr><td>Monthly Room / Bedspace Rent</td><td>Rent</td><td class="num">₱{{ number_format((float) $invoice->rent_amount, 2) }}</td></tr>
                    @if((float) $invoice->utilities_amount > 0)
                        <tr><td>Utilities Share</td><td>Utilities</td><td class="num">₱{{ number_format((float) $invoice->utilities_amount, 2) }}</td></tr>
                    @endif
                @endforelse
            </tbody>
        </table>
        </div>

        <div class="totals">
            <div><span>Total Amount Due</span><span class="num">₱{{ number_format((float) $invoice->total_amount, 2) }}</span></div>
            <div><span>Confirmed Payments</span><span class="num">-₱{{ number_format((float) $invoice->paid_amount, 2) }}</span></div>
            <div class="grand"><span>Remaining Balance</span><span class="num">₱{{ number_format($invoice->remainingBalance(), 2) }}</span></div>
        </div>

        @if(!empty($setting?->payment_instructions))
            <div class="box" style="margin-top:22px;">
                <div class="label">Payment Instructions</div>
                <div style="font-size:12px;line-height:1.5;">{!! nl2br(e($setting->payment_instructions)) !!}</div>
            </div>
        @endif
    </div>
</body>
</html>
