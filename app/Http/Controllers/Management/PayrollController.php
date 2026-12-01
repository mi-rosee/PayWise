<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Admin\PayrollController as BasePayrollController;

/** Same payroll run / lock / unlock logic as Admin, served from the Management area. */
class PayrollController extends BasePayrollController
{
    protected string $area = 'management';
}
