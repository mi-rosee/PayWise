<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\PayrollPeriod;
use App\Models\Payslip;
use App\Services\PayrollCalculator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PayrollController extends Controller
{
    /** 'admin' or 'management' – picks the view and route names. */
    protected string $area = 'admin';

    public function index(Request $request)
    {
        [$period, $periods] = PayrollPeriod::resolve($request->query('period'));
        $payslips = Payslip::with('employee.user')->where('payroll_period_id', $period->id)->get()
            ->sortBy('employee.employee_code');

        return view($this->area . '.payroll-processing', compact('period', 'periods', 'payslips'));
    }

    public function run(Request $request, PayrollCalculator $calc)
    {
        $period = PayrollPeriod::findOrFail($request->validate(['period_id' => ['required', 'exists:payroll_periods,id']])['period_id']);

        if ($period->status === 'Locked') {
            return back()->with('error', 'This pay period is locked. Unlock it before re-running payroll.');
        }

        $count = 0;
        DB::transaction(function () use ($period, $calc, &$count) {
            $employees = Employee::where('employment_status', 'Active')->where('monthly_salary', '>', 0)->get();
            foreach ($employees as $employee) {
                $existing = Payslip::where('payroll_period_id', $period->id)->where('employee_id', $employee->id)->first();
                if ($existing && $existing->status === 'Sent') {
                    continue; // never overwrite a payslip the employee already received
                }
                Payslip::updateOrCreate(
                    ['payroll_period_id' => $period->id, 'employee_id' => $employee->id],
                    $calc->compute($employee, $period) + ['status' => 'Computed', 'sent_at' => null]
                );
                $count++;
            }
            $period->update(['status' => 'Processed', 'processed_at' => now()]);
        });

        return redirect()->route($this->area . '.payroll.processing', ['period' => $period->id])
            ->with('status', "Payroll computed for {$count} employee(s).");
    }

    public function lock(PayrollPeriod $period)
    {
        if ($period->status !== 'Processed') {
            return back()->with('error', 'Run payroll before locking the period.');
        }
        $period->update(['status' => 'Locked']);

        return back()->with('status', 'Pay period locked.');
    }

    public function unlock(PayrollPeriod $period)
    {
        if ($period->status === 'Locked') {
            $period->update(['status' => 'Processed']);
        }

        return back()->with('status', 'Pay period unlocked.');
    }
}
