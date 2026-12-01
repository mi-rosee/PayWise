<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AttendanceLog;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\PayrollPeriod;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $request->validate(['date' => ['nullable', 'date']]);
        $date = Carbon::parse($request->query('date', now()->toDateString()))->toDateString();
        [$period] = PayrollPeriod::resolve();

        $employees = Employee::with('user')->where('employment_status', 'Active')->orderBy('employee_code')->get();

        $summary = AttendanceLog::selectRaw(
            "employee_id,
             SUM(CASE WHEN status IN ('Present','Late') THEN 1 ELSE 0 END) AS present_days,
             SUM(CASE WHEN status = 'Late' THEN 1 ELSE 0 END) AS late_count,
             SUM(CASE WHEN status = 'Absent' THEN 1 ELSE 0 END) AS absent_days"
        )
            ->whereBetween('work_date', [$period->start_date, $period->end_date])
            ->groupBy('employee_id')->get()->keyBy('employee_id');

        $logs = AttendanceLog::with('employee.user')->where('work_date', $date)->get();
        $pending = LeaveRequest::with('employee.user')->where('status', 'Pending')->oldest()->get();

        return view('admin.attendance', compact('employees', 'summary', 'logs', 'pending', 'date', 'period'));
    }

    /** Create or update one employee's log for one day. */
    public function store(Request $request)
    {
        $d = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'work_date'   => ['required', 'date'],
            'status'      => ['required', Rule::in(['Present', 'Late', 'Absent', 'On Leave'])],
            'time_in'     => ['nullable', 'date_format:H:i'],
            'time_out'    => ['nullable', 'date_format:H:i'],
        ]);

        $toMin = fn (string $t) => ((int) substr($t, 0, 2)) * 60 + (int) substr($t, 3, 2);
        $status = $d['status'];
        $in = $d['time_in'] ?? null;
        $out = $d['time_out'] ?? null;
        $hours = 0;
        $late = 0;

        if (in_array($status, ['Present', 'Late'], true)) {
            if ($in && $out) {
                $mins = $toMin($out) - $toMin($in);
                if ($mins <= 0) {
                    throw ValidationException::withMessages(['time_out' => 'Time out must be after time in.']);
                }
                $hours = round($mins / 60, 2);
            }
            if ($in) {
                $over = $toMin($in) - $toMin((string) Setting::get('shift_start'));
                if ($over > 0) {
                    $late = $over;
                    $status = 'Late';
                }
            }
        } else {
            $in = $out = null; // Absent / On Leave have no punches
        }

        AttendanceLog::updateOrCreate(
            ['employee_id' => $d['employee_id'], 'work_date' => Carbon::parse($d['work_date'])->toDateString()],
            ['time_in' => $in, 'time_out' => $out, 'hours_worked' => $hours, 'late_minutes' => $late, 'status' => $status]
        );

        return back()->with('status', 'Attendance saved.');
    }

    public function destroy(AttendanceLog $log)
    {
        $log->delete();

        return back()->with('status', 'Attendance log removed.');
    }

    public function reviewLeave(Request $request, LeaveRequest $leave)
    {
        $action = $request->validate(['action' => ['required', Rule::in(['approve', 'reject'])]])['action'];

        if ($leave->status !== 'Pending') {
            return back()->with('error', 'This request was already reviewed.');
        }

        DB::transaction(function () use ($leave, $action) {
            if ($action === 'approve') {
                $employee = Employee::lockForUpdate()->find($leave->employee_id);
                $col = $leave->balanceColumn();

                if ((float) $employee->$col < (float) $leave->days) {
                    throw ValidationException::withMessages(['leave' => 'Not enough leave balance to approve this request.']);
                }
                $employee->decrement($col, (float) $leave->days);

                // Mark the weekdays as "On Leave" in the attendance log
                $d = Carbon::parse($leave->start_date)->startOfDay();
                $last = Carbon::parse($leave->end_date)->startOfDay();
                while ($d->lte($last)) {
                    if (! $d->isWeekend()) {
                        AttendanceLog::updateOrCreate(
                            ['employee_id' => $leave->employee_id, 'work_date' => $d->toDateString()],
                            ['status' => 'On Leave', 'time_in' => null, 'time_out' => null, 'hours_worked' => 0, 'late_minutes' => 0]
                        );
                    }
                    $d->addDay();
                }
            }

            $leave->update([
                'status'      => $action === 'approve' ? 'Approved' : 'Rejected',
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now(),
            ]);
        });

        return back()->with('status', 'Leave request ' . ($action === 'approve' ? 'approved.' : 'rejected.'));
    }
}
