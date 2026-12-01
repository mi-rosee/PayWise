<?php

namespace App\Http\Controllers;

use App\Models\Payslip;
use Illuminate\Http\Request;

class PayslipPrintController extends Controller
{
    public function show(Request $request, Payslip $payslip)
    {
        $user = $request->user();
        $payslip->load('employee.user', 'period');

        if ($user->isAdmin() || $user->isManagement()) {
            // admins and management may view any payslip
        } else {
            abort_unless(
                $payslip->employee->user_id === $user->id && in_array($payslip->status, ['Generated', 'Sent'], true),
                403
            );
        }

        return view('payslips.print', compact('payslip'));
    }
}
