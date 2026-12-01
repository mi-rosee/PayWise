<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AttendanceLog;
use App\Models\Employee;
use App\Models\PayrollPeriod;
use App\Models\Payslip;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    protected string $area = 'admin';

    public const TYPES = [
        'payroll-summary' => 'Payroll summary',
        'deductions'      => 'Deductions report',
        'attendance'      => 'Attendance summary',
    ];

    public function index(Request $request)
    {
        [$period, $periods] = PayrollPeriod::resolve($request->query('period'));
        $slips = Payslip::where('payroll_period_id', $period->id);

        return view($this->area . '.reports', [
            'period'  => $period,
            'periods' => $periods,
            'types'   => self::TYPES,
            'totals'  => [
                'count'      => (clone $slips)->count(),
                'gross'      => (clone $slips)->sum('gross_pay'),
                'deductions' => (clone $slips)->sum('total_deductions'),
                'net'        => (clone $slips)->sum('net_pay'),
            ],
        ]);
    }

    public function export(Request $request, string $type)
    {
        abort_unless(isset(self::TYPES[$type]), 404);
        [$period] = PayrollPeriod::resolve($request->query('period'));
        $filename = "{$type}_{$period->start_date}_{$period->end_date}.csv";

        return response()->streamDownload(function () use ($type, $period) {
            $out = fopen('php://output', 'w');
            $safe = fn ($v) => is_string($v) && $v !== '' && in_array($v[0], ['=', '+', '-', '@'], true) ? "'" . $v : $v;

            if ($type === 'attendance') {
                fputcsv($out, ['Employee ID', 'Name', 'Days Present', 'Late (count)', 'Late (minutes)', 'Absences']);
                $rows = AttendanceLog::selectRaw(
                    "employee_id,
                     SUM(CASE WHEN status IN ('Present','Late') THEN 1 ELSE 0 END) AS present_days,
                     SUM(CASE WHEN status = 'Late' THEN 1 ELSE 0 END) AS late_count,
                     SUM(late_minutes) AS late_minutes,
                     SUM(CASE WHEN status = 'Absent' THEN 1 ELSE 0 END) AS absences"
                )->whereBetween('work_date', [$period->start_date, $period->end_date])
                    ->groupBy('employee_id')->get()->keyBy('employee_id');

                foreach (Employee::with('user')->orderBy('employee_code')->get() as $e) {
                    $r = $rows->get($e->id);
                    fputcsv($out, [$e->employee_code, $safe($e->full_name), $r->present_days ?? 0, $r->late_count ?? 0, $r->late_minutes ?? 0, $r->absences ?? 0]);
                }
            } else {
                $slips = Payslip::with('employee.user')->where('payroll_period_id', $period->id)->get()->sortBy('employee.employee_code');

                if ($type === 'deductions') {
                    fputcsv($out, ['Employee ID', 'Name', 'SSS', 'PhilHealth', 'Pag-IBIG', 'Withholding Tax', 'Total Deductions']);
                    foreach ($slips as $s) {
                        fputcsv($out, [$s->employee->employee_code, $safe($s->employee->full_name), $s->sss, $s->philhealth, $s->pagibig, $s->tax, $s->total_deductions]);
                    }
                } else {
                    fputcsv($out, ['Employee ID', 'Name', 'Basic Pay', 'Attendance Deduction', 'Gross Pay', 'Deductions', 'Net Pay', 'Status']);
                    foreach ($slips as $s) {
                        fputcsv($out, [$s->employee->employee_code, $safe($s->employee->full_name), $s->basic_pay, $s->attendance_deduction, $s->gross_pay, $s->total_deductions, $s->net_pay, $s->status]);
                    }
                }
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}
