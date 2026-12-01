<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PayrollPeriod;
use App\Models\Payslip;
use Illuminate\Http\Request;

class PayslipController extends Controller
{
    public function index(Request $request)
    {
        [$period, $periods] = PayrollPeriod::resolve($request->query('period'));
        $payslips = Payslip::with('employee.user')->where('payroll_period_id', $period->id)->get()
            ->sortBy('employee.employee_code');

        return view('admin.payslips', compact('period', 'periods', 'payslips'));
    }

    /** Computed -> Generated (visible to employees). */
    public function generate(Request $request)
    {
        $period = PayrollPeriod::findOrFail($request->validate(['period_id' => ['required', 'exists:payroll_periods,id']])['period_id']);

        if ($period->status === 'Draft') {
            return back()->with('error', 'Run payroll for this period first.');
        }

        $n = Payslip::where('payroll_period_id', $period->id)->where('status', 'Computed')->update(['status' => 'Generated']);

        return back()->with('status', "{$n} payslip(s) generated and now visible to employees.");
    }

    /** Generated -> Sent. */
    public function send(Request $request)
    {
        $period = PayrollPeriod::findOrFail($request->validate(['period_id' => ['required', 'exists:payroll_periods,id']])['period_id']);

        $slips = Payslip::with('employee.user')->where('payroll_period_id', $period->id)->where('status', 'Generated')->get();
        foreach ($slips as $slip) {
            // TODO: dispatch your email here, e.g.
            // Mail::to($slip->employee->user->work_email)->queue(new PayslipMail($slip));
            $slip->update(['status' => 'Sent', 'sent_at' => now()]);
        }

        return back()->with('status', "{$slips->count()} payslip(s) marked as sent.");
    }
}
