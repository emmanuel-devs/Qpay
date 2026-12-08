<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Statement - {{ Auth::user()->name }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&family=Syne:wght@800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; color: #000; margin: 40px; }
        .header { display: flex; justify-content: space-between; border-bottom: 2px solid #000; padding-bottom: 20px; margin-bottom: 40px; }
        .header h1 { font-family: 'Syne', sans-serif; font-size: 2.5rem; margin: 0; text-transform: uppercase; }
        .info-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 40px; }
        .info-label { font-size: 0.7rem; color: #666; text-transform: uppercase; letter-spacing: 1px; }
        .info-value { font-size: 1rem; font-weight: bold; margin-top: 5px; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background: #f8f9fa; border: 1px solid #ddd; padding: 12px; text-align: left; font-size: 0.8rem; text-transform: uppercase; font-weight: bold; }
        td { border: 1px solid #ddd; padding: 12px; font-size: 0.9rem; }
        
        .type-credit { color: #1b5e20; font-weight: bold; }
        .type-debit { color: #b71c1c; font-weight: bold; }
        
        .footer { margin-top: 50px; padding-top: 20px; border-top: 1px solid #ddd; display: flex; justify-content: space-between; align-items: flex-end; }
        .summary-box { background: #fcfcfc; border: 1px solid #eee; padding: 20px; min-width: 200px; }
        .summary-item { display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 0.9rem; }
        .closing-balance { border-top: 2px solid #000; padding-top: 10px; margin-top: 10px; font-weight: 800; font-size: 1.2rem; }

        @media print {
            .no-print { display: none; }
            body { margin: 0; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="header">
        <div>
            <h1>{{ $settings->site_name ?? 'QPAY' }}</h1>
            <div style="margin-top: 10px; font-size: 0.9rem;">
                {{ $settings->contact_email ?? 'support@qpay.com' }}<br>
                {{ $settings->contact_phone ?? '+1 (000) 000-0000' }}
            </div>
        </div>
        <div style="text-align: right;">
            <div style="font-size: 1.2rem; font-weight: 800;">ACCOUNT STATEMENT</div>
            <div style="margin-top: 5px; color: #666; font-size: 0.8rem;">
                GENERATED: {{ now()->format('Y-m-d H:i:s') }}
            </div>
        </div>
    </div>

    <div class="info-grid">
        <div>
            <div class="info-label">Account Holder</div>
            <div class="info-value">{{ Auth::user()->name }}</div>
        </div>
        <div style="text-align: right;">
            <div class="info-label">Statement Period</div>
            <div class="info-value">
                @if($startDate && $endDate)
                    {{ strtoupper(\Carbon\Carbon::parse($startDate)->format('d M Y')) }} - {{ strtoupper(\Carbon\Carbon::parse($endDate)->format('d M Y')) }}
                @else
                    ALL RECORDS TO DATE
                @endif
            </div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Description</th>
                <th>Reference</th>
                <th>Status</th>
                <th>Amount</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transactions as $tx)
                @php $dt = \Carbon\Carbon::parse($tx->created_at); @endphp
                <tr>
                    <td>{{ $dt->format('Y-m-d H:i') }}</td>
                    <td style="text-transform: uppercase;">{{ $tx->description }}</td>
                    <td style="font-family: monospace;">{{ $tx->reference }}</td>
                    <td>{{ $tx->status }}</td>
                    <td class="{{ $tx->type == 'CREDIT' ? 'type-credit' : 'type-debit' }}">
                        {{ $tx->type == 'CREDIT' ? '+' : '-' }}${{ number_format($tx->amount, 2) }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <div style="position: relative;">
            <div style="font-size: 0.7rem; color: #999;">NOTE</div>
            <div style="font-size: 0.8rem; color: #666; max-width: 400px; margin-top: 5px;">
                This is a computer-generated document and does not require a physical signature. All transactions have been verified by our secure banking core.
            </div>

            <!-- Authentic Bank Stamp -->
            @if(isset($settings) && $settings->favicon)
            <div style="position: absolute; left: 20px; top: -100px; width: 120px; height: 120px; border: 4px double rgba(0, 100, 255, 0.4); border-radius: 50%; display: flex; align-items: center; justify-content: center; transform: rotate(-15deg); pointer-events: none; opacity: 0.8;">
                <div style="width: 90px; height: 90px; border: 2px solid rgba(0, 100, 255, 0.3); border-radius: 50%; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                    <img src="{{ asset('storage/' . $settings->favicon) }}" style="width: 50px; opacity: 0.6; filter: grayscale(1) brightness(0.5) sepia(1) hue-rotate(180deg) saturate(2);">
                </div>
                <div style="position: absolute; width: 100%; height: 100%; font-size: 0.5rem; color: rgba(0, 100, 255, 0.4); font-weight: bold; text-align: center; text-transform: uppercase; animation: none;">
                    <div style="margin-top: 5px;">VERIFIED</div>
                    <div style="margin-top: 85px;">CORE SECURE</div>
                </div>
            </div>
            @endif
        </div>
        <div class="summary-box">
            <div class="summary-item">
                <span>Total Inflow:</span>
                <span style="color: #1b5e20;">+${{ number_format($transactions->where('type', 'CREDIT')->sum('amount'), 2) }}</span>
            </div>
            <div class="summary-item">
                <span>Total Outflow:</span>
                <span style="color: #b71c1c;">-${{ number_format($transactions->where('type', 'DEBIT')->sum('amount'), 2) }}</span>
            </div>
            <div class="summary-item closing-balance">
                <span>Closing Balance:</span>
                <span>${{ number_format(Auth::user()->balance, 2) }}</span>
            </div>
        </div>
    </div>

    <div style="text-align: center; margin-top: 50px;" class="no-print">
        <button onclick="window.close()" style="padding: 10px 30px; cursor: pointer; background: #000; color: #fff; border: none;">Close Window</button>
    </div>
</body>
</html>
