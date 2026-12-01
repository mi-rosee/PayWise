<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payslip – {{ $payslip->employee->full_name }} – {{ $payslip->period->label }}</title>
    <style>
        body { font-family: Arial, Helvetica, sans-serif; color: #111; max-width: 640px; margin: 32px auto; padding: 0 16px; }
        h1 { font-size: 20px; margin: 0; } .muted { color: #666; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; font-size: 14px; }
        td { padding: 8px 4px; border-bottom: 1px solid #ddd; } td:last-child { text-align: right; font-family: monospace; }
        tr.total td { font-weight: bold; font-size: 16px; border-top: 2px solid #111; border-bottom: none; }
        .head { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid #111; padding-bottom: 12px; }
        button { margin-top: 20px; padding: 8px 16px; cursor: pointer; }
        @media print { button { display: none; } }
    </style>
</head>
<body>
    <div class="head">
        <div>
            <h1>{{ \App\Models\Setting::get('company_name', 'PayWise') }}</h1>
            <div class="muted">Payslip &middot; {{ $payslip->period->label }}</div>
        </div>
        <div class="muted" style="text-align:right">
            {{ $payslip->employee->full_name }}<br>
            {{ $payslip->employee->employee_code }}<br>
            {{ $payslip->employee->position }}
        </div>
    </div>

    <table>
        <tr><td>Basic pay</td><td>₱{{ number_format($payslip->basic_pay, 2) }}</td></tr>
        <tr><td>Less: absences / lates</td><td>-₱{{ number_format($payslip->attendance_deduction, 2) }}</td></tr>
        <tr><td><strong>Gross pay</strong></td><td><strong>₱{{ number_format($payslip->gross_pay, 2) }}</strong></td></tr>
        <tr><td>SSS</td><td>-₱{{ number_format($payslip->sss, 2) }}</td></tr>
        <tr><td>PhilHealth</td><td>-₱{{ number_format($payslip->philhealth, 2) }}</td></tr>
        <tr><td>Pag-IBIG</td><td>-₱{{ number_format($payslip->pagibig, 2) }}</td></tr>
        <tr><td>Withholding tax</td><td>-₱{{ number_format($payslip->tax, 2) }}</td></tr>
        <tr class="total"><td>Net pay</td><td>₱{{ number_format($payslip->net_pay, 2) }}</td></tr>
    </table>

    <p class="muted">Status: {{ $payslip->status }}</p>
    <button onclick="window.print()">Print / Save as PDF</button>
</body>
</html>
