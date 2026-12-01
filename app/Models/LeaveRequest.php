<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeaveRequest extends Model
{
    protected $guarded = [];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    /** Which employee balance column this leave type draws from. */
    public function balanceColumn(): string
    {
        return $this->leave_type === 'Sick Leave' ? 'sick_balance' : 'vacation_balance';
    }

    /** Number of weekdays (Mon–Fri) between two dates, inclusive. */
    public static function weekdays(string $start, string $end): int
    {
        $d = Carbon::parse($start)->startOfDay();
        $last = Carbon::parse($end)->startOfDay();
        $n = 0;
        while ($d->lte($last)) {
            if (! $d->isWeekend()) {
                $n++;
            }
            $d->addDay();
        }

        return $n;
    }
}
