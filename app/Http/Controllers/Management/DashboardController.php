<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\AttendanceLog;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\PayrollPeriod;
use App\Models\Payslip;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        [$period] = PayrollPeriod::resolve();
        $today = now()->startOfDay();

        // ---- KPI cards ----
        $active = Employee::where('employment_status', 'Active');
        $activeCount = (clone $active)->count();
        $departmentCount = (clone $active)->whereNotNull('department')->where('department', '!=', '')->distinct()->count('department');

        $slips = Payslip::where('payroll_period_id', $period->id);
        $net = (float) (clone $slips)->sum('net_pay');
        $deductions = (float) (clone $slips)->sum('total_deductions');
        $slipCount = (clone $slips)->count();

        $prev = PayrollPeriod::where('start_date', '<', $period->start_date)->orderByDesc('start_date')->first();
        $prevNet = $prev ? (float) Payslip::where('payroll_period_id', $prev->id)->sum('net_pay') : 0;
        $netChange = $prevNet > 0 ? (($net - $prevNet) / $prevNet) * 100 : null;

        $pending = LeaveRequest::with('employee.user')->where('status', 'Pending');
        $pendingCount = (clone $pending)->count();
        $pendingSoon = (clone $pending)->where('start_date', '<=', $today->copy()->addDays(3)->toDateString())->count();
        $pendingList = (clone $pending)->oldest()->limit(5)->get();

        // ---- Trend: last 6 periods (oldest -> newest) ----
        $trend = PayrollPeriod::orderByDesc('start_date')->limit(6)->get()->reverse()->values()
            ->map(function ($p) use ($period) {
                return [
                    'label'   => Carbon::parse($p->start_date)->format('M j') . '–' . Carbon::parse($p->end_date)->format('j'),
                    'value'   => (float) Payslip::where('payroll_period_id', $p->id)->sum('net_pay'),
                    'current' => $p->id === $period->id,
                ];
            });
        $trendMax = max(1, $trend->max('value'));

        // ---- Payroll by department (current period, net pay) ----
        $byDept = Payslip::join('employees', 'employees.id', '=', 'payslips.employee_id')
            ->where('payslips.payroll_period_id', $period->id)
            ->selectRaw("COALESCE(NULLIF(employees.department, ''), 'Unassigned') AS dept, SUM(payslips.net_pay) AS total")
            ->groupBy('dept')->orderByDesc('total')->limit(5)->get();
        $deptTotal = max(1, (float) $byDept->sum('total'));

        // ---- Smart alerts (all computed) ----
        $alerts = [];

        $end = Carbon::parse($period->end_date)->startOfDay();
        $days = (int) $today->diffInDays($end, false);
        if ($period->status !== 'Locked') {
            $alerts[] = $days >= 0
                ? ['tone' => 'amber', 'title' => $days === 0 ? 'Payroll cut-off is today' : "Payroll cut-off in {$days} day" . ($days === 1 ? '' : 's'),
                   'text' => 'Cut-off ' . $end->format('M j') . ' for this period (' . $period->status . ').']
                : ['tone' => 'rose', 'title' => 'Cut-off passed ' . abs($days) . ' day(s) ago',
                   'text' => 'This period is still ' . $period->status . '. Run and lock payroll.'];
        }

        $missing = Employee::where('employment_status', 'Active')
            ->whereDoesntHave('attendanceLogs', fn ($q) => $q->whereBetween('work_date', [$period->start_date, $today->toDateString()]))
            ->count();
        if ($missing > 0) {
            $alerts[] = ['tone' => 'rose', 'title' => "{$missing} missing attendance record" . ($missing === 1 ? '' : 's'),
                         'text' => 'Active employees with no logs yet this period.'];
        }

        $invalid = Employee::where('employment_status', 'Active')->where(function ($q) {
            $q->where('monthly_salary', '<=', 0)
              ->orWhereNull('sss_no')->orWhere('sss_no', '')
              ->orWhereNull('philhealth_no')->orWhere('philhealth_no', '')
              ->orWhereNull('pagibig_no')->orWhere('pagibig_no', '')
              ->orWhereNull('tin')->orWhere('tin', '');
        })->count();
        if ($invalid > 0) {
            $alerts[] = ['tone' => 'rose', 'title' => "{$invalid} incomplete employee record" . ($invalid === 1 ? '' : 's'),
                         'text' => 'Missing salary or SSS / PhilHealth / Pag-IBIG / TIN numbers.'];
        }

        if ($pendingCount > 0) {
            $alerts[] = ['tone' => 'sky', 'title' => "{$pendingCount} approval" . ($pendingCount === 1 ? '' : 's') . ' pending',
                         'text' => 'Leave requests awaiting HR review.'];
        }

        return view('management.dashboard', compact(
            'period', 'activeCount', 'departmentCount', 'net', 'netChange', 'deductions', 'slipCount',
            'pendingCount', 'pendingSoon', 'pendingList', 'trend', 'trendMax', 'byDept', 'deptTotal', 'alerts'
        ));
    }
}
