<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\PayrollPeriod;
use App\Models\Payslip;

class DashboardController extends Controller
{
    public function index()
    {
        [$period] = PayrollPeriod::resolve();
        $slips = Payslip::where('payroll_period_id', $period->id);

        return view('admin.dashboard', [
            'period'         => $period,
            'activeCount'    => Employee::where('employment_status', 'Active')->count(),
            'pendingLeaves'  => LeaveRequest::with('employee.user')->where('status', 'Pending')->latest()->limit(5)->get(),
            'pendingCount'   => LeaveRequest::where('status', 'Pending')->count(),
            'slipCount'      => (clone $slips)->count(),
            'totalNet'       => (clone $slips)->sum('net_pay'),
            'totalGross'     => (clone $slips)->sum('gross_pay'),
            'totalDeduct'    => (clone $slips)->sum('total_deductions'),
        ]);
    }
}
