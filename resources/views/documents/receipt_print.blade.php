@php
    $isVerifiedReceipt = $payment->status === 'verified';
    $badgeColors = match ($payment->status) {
        'verified' => 'background:#DCFCE7;color:#166534;',
        'pending' => 'background:#FEF3C7;color:#92400E;',
        'rejected' => 'background:#FEE2E2;color:#991B1B;',
        default => 'background:#F3EEE5;color:#242321;',
    };
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $isVerifiedReceipt ? 'Official Receipt' : 'Payment Record' }} {{ $payment->receipt_number }} — QuickStay</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body { font-family: Inter, system-ui, sans-serif; background: #FAF8F3; color: #242321; margin: 0; padding: 24px; overflow-x: hidden; }
        .sheet { max-width: 680px; width: 100%; margin: 0 auto; background: #FFF; border: 1px solid #E8E0D5; border-radius: 16px; padding: 32px; overflow-wrap: anywhere; }
        .head { display: flex; justify-content: space-between; gap: 12px; flex-wrap: wrap; border-bottom: 2px solid #C99642; padding-bottom: 16px; margin-bottom: 22px; }
        .badge { display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 11px; font-weight: 700; text-transform: uppercase; {{ $badgeColors }} }
        .row { display: flex; justify-content: space-between; gap: 10px; flex-wrap: wrap; padding: 10px 0; border-bottom: 1px solid #F3EEE5; font-size: 13px; }
        .amount-box { margin-top: 20px; padding: 18px; border-radius: 12px; background: #FAF8F3; border: 1px solid #E8E0D5; display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; }
        .actions { max-width: 680px; width: 100%; margin: 0 auto 14px; display: flex; justify-content: flex-end; }
        .btn { padding: 8px 18px; border-radius: 999px; background: #242321; color: #FAF8F3; font-size: 12px; font-weight: 700; border: none; cursor: pointer; }
        @media (max-width: 640px) { body { padding: 12px; } .sheet { padding: 18px; border-radius: 12px; } }
        @media print { .actions { display: none; } body { background: #FFF; padding: 0; } .sheet { border: none; } }
    </style>
</head>
<body>
    <div class="actions">
        <button type="button" onclick="window.print()" class="btn">{{ $isVerifiedReceipt ? 'Print / Save Receipt PDF' : 'Print Payment Record' }}</button>
    </div>
    <div class="sheet">
        <div class="head">
            <div>
                <div style="font-size:20px;font-weight:800;">QUICKSTAY <span style="color:#C99642;">MINDORO</span></div>
                <div style="font-size:12px;color:#77736B;">
                    {{ $isVerifiedReceipt ? 'Official Rental Payment Receipt' : ($payment->status === 'pending' ? 'Payment Submission Record (Pending Owner Verification)' : 'Payment Transaction Record (' . ucfirst($payment->status) . ')') }}
                </div>
            </div>
            <div style="text-align:right;">
                <div style="font-family:monospace;font-size:15px;font-weight:800;">{{ $payment->receipt_number }}</div>
                <span class="badge">{{ strtoupper($payment->status) }}</span>
            </div>
        </div>

        <div class="row"><span>Received From (Tenant)</span><strong>{{ $payment->tenant?->name }}</strong></div>
        <div class="row"><span>Boarding House</span><strong>{{ $payment->property?->title }}</strong></div>
        <div class="row"><span>Unit Assigned</span><strong>{{ $payment->invoice?->room?->room_number ?? 'N/A' }} {{ $payment->invoice?->bedspace ? '• ' . $payment->invoice->bedspace->bed_code : '' }}</strong></div>
        <div class="row"><span>Applied Invoice</span><strong style="font-family:monospace;">{{ $payment->invoice?->invoice_number ?? 'Direct Account Payment' }}</strong></div>
        <div class="row"><span>Payment Method</span><strong>{{ strtoupper($payment->method) }} {{ $payment->reference_number ? '(' . $payment->reference_number . ')' : '' }}</strong></div>
        <div class="row"><span>Date Recorded</span><strong>{{ ($payment->paid_at ?? $payment->created_at)?->timezone('Asia/Manila')->format('M d, Y g:i A') }} PHT</strong></div>
        <div class="row"><span>Verified By</span><strong>{{ $payment->verifier?->name ?? 'Pending Owner Confirmation' }}</strong></div>

        <div class="amount-box">
            <div>
                <div style="font-size:11px;font-weight:700;text-transform:uppercase;color:#77736B;">Amount Paid</div>
                @if($payment->invoice)
                    <div style="font-size:12px;color:#77736B;margin-top:2px;">Remaining Invoice Balance: ₱{{ number_format($payment->invoice->remainingBalance(), 2) }}</div>
                @endif
            </div>
            <div style="font-family:monospace;font-size:24px;font-weight:800;color:#242321;">₱{{ number_format((float) $payment->amount, 2) }}</div>
        </div>

        @if($payment->notes)
            <p style="font-size:12px;color:#77736B;margin-top:16px;">Notes: {{ $payment->notes }}</p>
        @endif
    </div>
</body>
</html>
