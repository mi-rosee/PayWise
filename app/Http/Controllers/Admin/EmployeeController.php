<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $employees = Employee::with('user')
            ->when($q !== '', function ($query) use ($q) {
                $query->where('employee_code', 'like', "%{$q}%")
                    ->orWhere('position', 'like', "%{$q}%")
                    ->orWhere('department', 'like', "%{$q}%")
                    ->orWhereHas('user', fn ($u) => $u
                        ->where('first_name', 'like', "%{$q}%")
                        ->orWhere('last_name', 'like', "%{$q}%")
                        ->orWhere('work_email', 'like', "%{$q}%"));
            })
            ->orderBy('employee_code')
            ->paginate(15)
            ->withQueryString();

        return view('admin.employees', compact('employees', 'q'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        $tempPassword = Str::random(10);
        $employee = DB::transaction(function () use ($data, $tempPassword) {
            $user = User::create([
                'first_name' => $data['first_name'],
                'last_name'  => $data['last_name'],
                'work_email' => $data['work_email'],
                'role'       => 'Employee',
                'password'   => Hash::make($tempPassword),
            ]);

            return $user->employee()->create(
                collect($data)->except(['first_name', 'last_name', 'work_email'])->all()
                + ['employee_code' => Employee::nextCode()]
            );
        });

        return redirect()->route('admin.employees')
            ->with('status', "Employee {$employee->employee_code} added.")
            ->with('temp_password', ['code' => $employee->employee_code, 'password' => $tempPassword]);
    }

    public function update(Request $request, Employee $employee)
    {
        $data = $request->validate($this->rules($employee->user_id));

        DB::transaction(function () use ($data, $employee) {
            $employee->user?->update([
                'first_name' => $data['first_name'],
                'last_name'  => $data['last_name'],
                'work_email' => $data['work_email'],
            ]);
            $employee->update(collect($data)->except(['first_name', 'last_name', 'work_email'])->all());
        });

        return back()->with('status', "{$employee->employee_code} updated.");
    }

    public function approve(Employee $employee)
    {
        $employee->update([
            'employment_status' => 'Active',
        ]);

        return back()->with('status', "{$employee->employee_code} account approved and activated.");
    }

    public function deny(Employee $employee)
    {
        $employee->update([
            'employment_status' => 'Denied',
        ]);

        return back()->with('status', "{$employee->employee_code} account registration denied.");
    }

    public function destroy(Employee $employee)
    {
        if ($employee->payslips()->exists()) {
            return back()->with('error', 'This employee has payslip history and cannot be deleted. Set their status to Inactive instead.');
        }

        DB::transaction(function () use ($employee) {
            $user = $employee->user;
            $employee->delete();
            $user?->delete();
        });

        return back()->with('status', 'Employee deleted.');
    }

    private function rules(?int $userId = null): array
    {
        return [
            'first_name'        => ['required', 'string', 'max:255'],
            'last_name'         => ['required', 'string', 'max:255'],
            'work_email'        => ['required', 'email', 'max:255', Rule::unique('users', 'work_email')->ignore($userId)],
            'department'        => ['nullable', 'string', 'max:255'],
            'position'          => ['nullable', 'string', 'max:255'],
            'employment_status' => ['required', Rule::in(['Pending', 'Active', 'Denied', 'Inactive'])],
            'pay_cycle'         => ['required', Rule::in(['Semi-Monthly', 'Monthly'])],
            'monthly_salary'    => ['required', 'numeric', 'min:0', 'max:99999999'],
            'date_hired'        => ['nullable', 'date'],
            'sss_no'            => ['nullable', 'string', 'max:50'],
            'philhealth_no'     => ['nullable', 'string', 'max:50'],
            'pagibig_no'        => ['nullable', 'string', 'max:50'],
            'tin'               => ['nullable', 'string', 'max:50'],
            'bank_name'         => ['nullable', 'string', 'max:100'],
            'bank_account'      => ['nullable', 'string', 'max:50'],
        ];
    }
}