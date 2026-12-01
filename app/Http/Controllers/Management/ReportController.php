<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Admin\ReportController as BaseReportController;

/** Same reports and CSV exports as Admin, served from the Management area. */
class ReportController extends BaseReportController
{
    protected string $area = 'management';
}
