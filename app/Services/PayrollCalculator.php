<?php

namespace App\Services;

use App\Models\AttendanceLog;
use App\Models\Employee;
use App\Models\PayrollPeriod;
use App\Models\Setting;

/**
 * Computes one employee's pay for one pay period.
 * Statutory contributions and tax are computed on the MONTHLY salary and
 * split evenly across the pay cycle (2 for Semi-Monthly, 1 for Monthly).
 */
class PayrollCalculator
{
    public function compute(Employee $e, PayrollPeriod $p): array
    {
        $monthly = (float) $e->monthly_salary;
        $splits  = $e->pay_cycle === 'Monthly' ? 1 : 2;
        $days    = max(1, (float) Setting::get('working_days_per_month'));
        $hours   = max(1, (float) Setting::get('hours_per_day'));

        $basic = $monthly / $splits;
        $daily = $monthly / $days;

        // Attendance deductions (only explicitly logged absences / late minutes)
        $logs = AttendanceLog::where('employee_id', $e->id)
            ->whereBetween('work_date', [$p->start_date, $p->end_date]);
        $absent  = (clone $logs)->where('status', 'Absent')->count();
        $lateMin = (int) (clone $logs)->sum('late_minutes');
        $attendanceDeduction = ($absent * $daily) + ($lateMin * ($daily / $hours / 60));

        $gross = max(0, $basic - $attendanceDeduction);

        // Monthly statutory contributions (employee share)
        $msc = min(
            max(round($monthly / 500) * 500, (float) Setting::get('sss_min_msc')),
            (float) Setting::get('sss_max_msc')
        );
        $sss = $msc * (float) Setting::get('sss_rate');

        $phBase = min(
            max($monthly, (float) Setting::get('philhealth_min_base')),
            (float) Setting::get('philhealth_max_base')
        );
        $philhealth = $phBase * (float) Setting::get('philhealth_rate');

        $pagibig = min($monthly, (float) Setting::get('pagibig_max_base')) * (float) Setting::get('pagibig_rate');

        $taxable = max(0, $monthly - $sss - $philhealth - $pagibig);
        $tax = $this->withholdingTax($taxable);

        $row = [
            'basic_pay'            => round($basic, 2),
            'attendance_deduction' => round($attendanceDeduction, 2),
            'gross_pay'            => round($gross, 2),
            'sss'                  => round($sss / $splits, 2),
            'philhealth'           => round($philhealth / $splits, 2),
            'pagibig'              => round($pagibig / $splits, 2),
            'tax'                  => round($tax / $splits, 2),
        ];
        $row['total_deductions'] = round($row['sss'] + $row['philhealth'] + $row['pagibig'] + $row['tax'], 2);
        $row['net_pay'] = round(max(0, $row['gross_pay'] - $row['total_deductions']), 2);

        return $row;
    }

    private function withholdingTax(float $monthlyTaxable): float
    {
        $brackets = json_decode((string) Setting::get('tax_brackets'), true) ?: [];
        usort($brackets, fn ($a, $b) => $a['over'] <=> $b['over']);

        $tax = 0.0;
        foreach ($brackets as $b) {
            if ($monthlyTaxable > (float) $b['over']) {
                $tax = (float) $b['base'] + ($monthlyTaxable - (float) $b['over']) * (float) $b['rate'];
            }
        }

        return $tax;
    }
}
