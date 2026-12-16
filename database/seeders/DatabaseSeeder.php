<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Setting::defaults() as $key => $value) {
            Setting::firstOrCreate(['key' => $key], ['value' => $value]);
        }

        // Fixed Payroll Admin account
        User::updateOrCreate(
            ['work_email' => 'admin@paywise.local'],
            [
                'first_name'   => 'System',
                'last_name'    => 'Admin',
                'company_code' => 'ADMIN-001',
                'role'         => 'Payroll Admin',
                'password'     => Hash::make('Admin@12345'),
            ]
        );

        // Fixed HR account
        User::updateOrCreate(
            ['work_email' => 'hr@paywise.local'],
            [
                'first_name'   => 'HR',
                'last_name'    => 'Manager',
                'company_code' => 'HR-001',
                'role'         => 'HR',
                'password'     => Hash::make('Hr@12345'),
            ]
        );

        // Demo employees (delete for production)
        $demo = [
            ['Maria', 'Santos', 'maria.santos@company.com', 'Teacher', 'Academics', 32000],
            ['Juan', 'Dela Cruz', 'juan.delacruz@company.com', 'Registrar', 'Administration', 28000],
        ];

        foreach ($demo as [$first, $last, $email, $position, $dept, $salary]) {
            $user = User::firstOrCreate(
                ['work_email' => $email],
                [
                    'first_name'   => $first,
                    'last_name'    => $last,
                    'company_code' => 'EMP-DEMO',
                    'role'         => 'Employee',
                    'password'     => Hash::make('password123'),
                ]
            );

            if (! $user->employee) {
                $user->employee()->create([
                    'employee_code'  => Employee::nextCode(),
                    'position'       => $position,
                    'department'     => $dept,
                    'monthly_salary' => $salary,
                    'date_hired'     => '2025-06-01',
                ]);
            }
        }
    }
}