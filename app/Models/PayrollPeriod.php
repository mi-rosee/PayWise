<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PayrollPeriod extends Model
{
    protected $guarded = [];

    public function payslips(): HasMany
    {
        return $this->hasMany(Payslip::class);
    }

    public function getLabelAttribute(): string
    {
        return Carbon::parse($this->start_date)->format('M j') . ' – ' . Carbon::parse($this->end_date)->format('M j, Y');
    }

    /** [start, end] of the semi-monthly period containing $date. */
    public static function rangeFor(Carbon $date): array
    {
        if ($date->day <= 15) {
            return [$date->copy()->startOfMonth(), $date->copy()->day(15)];
        }

        return [$date->copy()->day(16), $date->copy()->endOfMonth()];
    }

    public static function currentLabel(): string
    {
        [$s, $e] = static::rangeFor(now());

        return $s->format('M j') . ' – ' . $e->format('M j, Y');
    }

    public static function forDate(Carbon $date): self
    {
        [$s, $e] = static::rangeFor($date);

        return static::firstOrCreate([
            'start_date' => $s->toDateString(),
            'end_date'   => $e->toDateString(),
        ]);
    }

    /** Returns [selectedPeriod, listOfRecentPeriods]. Defaults to the current period. */
    public static function resolve($id = null): array
    {
        $current = static::forDate(now());
        static::forDate(Carbon::parse($current->start_date)->subDay()); // make sure previous period exists
        $periods = static::orderByDesc('start_date')->limit(24)->get();
        $selected = $id ? $periods->firstWhere('id', (int) $id) : null;

        return [$selected ?? $periods->firstWhere('id', $current->id), $periods];
    }
}
