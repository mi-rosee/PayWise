<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\AttendanceLog;
use App\Models\LeaveRequest;
use App\Models\PayrollPeriod;
use App\Models\Payslip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class PortalController extends Controller
{
    private function me(Request $request)
    {
        return $request->user()->ensureEmployeeProfile();
    }

    public function dashboard(Request $request)
    {
        $employee = $this->me($request);
        $latest = Payslip::with('period')->where('employee_id', $employee->id)
            ->whereIn('status', ['Generated', 'Sent'])->latest('id')->first();

        return view('employee.dashboard', [
            'employee'     => $employee,
            'lastNetPay'   => $latest?->net_pay,
            'leaveBalance' => (float) $employee->vacation_balance + (float) $employee->sick_balance,
        ]);
    }

    public function payslips(Request $request)
    {
        $employee = $this->me($request);
        $payslips = Payslip::with('period')->where('employee_id', $employee->id)
            ->whereIn('status', ['Generated', 'Sent'])->get()
            ->sortByDesc(fn ($p) => $p->period->start_date)->values();

        return view('employee.payslips', compact('payslips'));
    }

    public function attendance(Request $request)
    {
        $employee = $this->me($request);
        $period = PayrollPeriod::forDate(now());

        return view('employee.attendance', [
            'vacationBalance' => (float) $employee->vacation_balance,
            'sickBalance'     => (float) $employee->sick_balance,
            'leaves'          => LeaveRequest::where('employee_id', $employee->id)->latest()->limit(20)->get(),
            'pendingLeaves'   => LeaveRequest::where('employee_id', $employee->id)->where('status', 'Pending')->count(),
            'logs'            => AttendanceLog::where('employee_id', $employee->id)
                ->whereBetween('work_date', [$period->start_date, $period->end_date])->orderByDesc('work_date')->get(),
        ]);
    }

    public function storeLeave(Request $request)
    {
        $employee = $this->me($request);
        $d = $request->validate([
            'leave_type' => ['required', Rule::in(['Vacation Leave', 'Sick Leave', 'Emergency Leave'])],
            'start_date' => ['required', 'date'],
            'end_date'   => ['required', 'date', 'after_or_equal:start_date'],
            'reason'     => ['nullable', 'string', 'max:500'],
        ]);

        $days = LeaveRequest::weekdays($d['start_date'], $d['end_date']);
        if ($days < 1) {
            return back()->withInput()->with('error', 'The selected dates only include weekends.');
        }

        $overlap = LeaveRequest::where('employee_id', $employee->id)
            ->whereIn('status', ['Pending', 'Approved'])
            ->where('start_date', '<=', $d['end_date'])->where('end_date', '>=', $d['start_date'])->exists();
        if ($overlap) {
            return back()->withInput()->with('error', 'You already have a leave request covering those dates.');
        }

        $col = (new LeaveRequest(['leave_type' => $d['leave_type']]))->balanceColumn();
        if ((float) $employee->$col < $days) {
            return back()->withInput()->with('error', "Not enough balance: you requested {$days} day(s) but only have {$employee->$col}.");
        }

        LeaveRequest::create($d + ['employee_id' => $employee->id, 'days' => $days, 'status' => 'Pending']);

        return back()->with('status', 'Leave request submitted for review.');
    }

    public function profile(Request $request)
    {
        return view('employee.profile', ['employee' => $this->me($request)]);
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();
        $d = $request->validate([
            'first_name'   => ['required', 'string', 'max:255'],
            'last_name'    => ['required', 'string', 'max:255'],
            'email'        => ['required', 'email', 'max:255', Rule::unique('users', 'work_email')->ignore($user->id)],
            'bank_name'    => ['nullable', 'string', 'max:100'],
            'bank_account' => ['nullable', 'string', 'max:50'],
        ]);

        $user->update(['first_name' => $d['first_name'], 'last_name' => $d['last_name'], 'work_email' => $d['email']]);
        $this->me($request)->update(['bank_name' => $d['bank_name'] ?? null, 'bank_account' => $d['bank_account'] ?? null]);

        return back()->with('status', 'Profile details updated.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'string'],
            'password'         => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if (! Hash::check($request->current_password, $request->user()->password)) {
            return back()->withErrors(['current_password' => 'Your current password is incorrect.']);
        }
        $request->user()->update(['password' => Hash::make($request->password)]);

        return back()->with('status', 'Password updated.');
    }
}
