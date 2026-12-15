<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>QuickStay Financial Report — {{ $report['filters']['date_from'] }} to {{ $report['filters']['date_to'] }}</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body { font-family: Inter, system-ui, sans-serif; background: #FAF8F3; color: #242321; margin: 0; padding: 24px; overflow-x: hidden; }
        .sheet { max-width: 960px; width: 100%; margin: 0 auto; background: #FFF; border: 1px solid #E8E0D5; border-radius: 16px; padding: 32px; overflow-wrap: anywhere; }
        .head-bar { display: flex; justify-content: space-between; gap: 12px; flex-wrap: wrap; border-bottom: 2px solid #C99642; padding-bottom: 14px; }
        .kpis { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; margin: 18px 0; }
        .kpi { background: #FAF8F3; border: 1px solid #E8E0D5; border-radius: 10px; padding: 12px; min-width: 0; }
        .kpi .l { font-size: 10px; font-weight: 700; text-transform: uppercase; color: #77736B; }
        .kpi .v { font-family: monospace; font-size: 17px; font-weight: 800; margin-top: 4px; }
        .table-wrap { width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch; }
        table { width: 100%; border-collapse: collapse; margin-top: 18px; font-size: 12px; }
        th { text-align: left; font-size: 10px; text-transform: uppercase; color: #77736B; border-bottom: 2px solid #E8E0D5; padding: 8px 6px; }
        td { padding: 8px 6px; border-bottom: 1px solid #F3EEE5; }
        .num { text-align: right; font-family: monospace; font-weight: 700; white-space: nowrap; }
        .actions { max-width: 960px; width: 100%; margin: 0 auto 14px; display: flex; justify-content: flex-end; }
        .btn { padding: 8px 18px; border-radius: 999px; background: #242321; color: #FAF8F3; font-size: 12px; font-weight: 700; border: none; cursor: pointer; }
        @media (max-width: 640px) { body { padding: 12px; } .sheet { padding: 18px; border-radius: 12px; } .kpis { grid-template-columns: 1fr; } }
        @media print { .actions { display: none; } body { background: #FFF; padding: 0; } .sheet { border: none; padding: 8px; } }
    </style>
</head>
<body>
    <div class="actions"><button type="button" onclick="window.print()" class="btn">Print / Save PDF Report</button></div>
    <div class="sheet">
        <div class="head-bar">
            <div>
                <div style="font-size:20px;font-weight:800;">QUICKSTAY <span style="color:#C99642;">FINANCIAL REPORT</span></div>
                <div style="font-size:12px;color:#77736B;">Owner: {{ $owner->name }} &bull; Period: {{ $report['filters']['date_from'] }} to {{ $report['filters']['date_to'] }} (PHT)</div>
            </div>
            <div style="text-align:right;font-size:11px;color:#77736B;">Generated {{ now('Asia/Manila')->format('M d, Y g:i A') }} PHT</div>
        </div>

        <div class="kpis">
            <div class="kpi"><div class="l">Expected Rental Income</div><div class="v">₱{{ number_format($report['summary']['expectedRent'], 2) }}</div></div>
            <div class="kpi"><div class="l">Confirmed Collections</div><div class="v" style="color:#166534;">₱{{ number_format($report['summary']['confirmedCollected'], 2) }}</div></div>
            <div class="kpi"><div class="l">Pending Payment Proofs</div><div class="v" style="color:#8D6523;">₱{{ number_format($report['summary']['pendingCollections'], 2) }}</div></div>
            <div class="kpi"><div class="l">Outstanding Balances</div><div class="v" style="color:#B91C1C;">₱{{ number_format($report['summary']['outstandingReceivables'], 2) }}</div></div>
            <div class="kpi"><div class="l">Recorded Expenses</div><div class="v">₱{{ number_format($report['summary']['totalExpenses'], 2) }}</div></div>
            <div class="kpi"><div class="l">Net Cash Collection</div><div class="v">₱{{ number_format($report['summary']['netCashIncome'], 2) }}</div></div>
        </div>

        <h3 style="margin-top:24px;font-size:14px;">Monthly Collection &amp; Expense Summary</h3>
        <div class="table-wrap">
        <table>
            <thead><tr><th>Month</th><th class="num">Expected</th><th class="num">Confirmed Cash</th><th class="num">Expenses</th><th class="num">Net Cash</th></tr></thead>
            <tbody>
                @forelse($report['monthlySummary'] as $mRow)
                    <tr>
                        <td>{{ $mRow['period'] }}</td>
                        <td class="num">₱{{ number_format($mRow['expected'], 2) }}</td>
                        <td class="num">₱{{ number_format($mRow['collected'], 2) }}</td>
                        <td class="num">₱{{ number_format($mRow['expenses'], 2) }}</td>
                        <td class="num">₱{{ number_format($mRow['net'], 2) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" style="text-align:center;color:#77736B;">No monthly activity recorded in period.</td></tr>
                @endforelse
            </tbody>
        </table>
        </div>
    </div>
</body>
</html>
