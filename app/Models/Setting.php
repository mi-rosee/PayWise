<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $primaryKey = 'key';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['key', 'value'];

    /**
     * Defaults used when a setting hasn't been saved yet.
     * NOTE: statutory rates change by law. Verify them against the latest
     * SSS / PhilHealth / Pag-IBIG / BIR circulars and edit in System Settings.
     */
    public static function defaults(): array
    {
        return [
            'company_name'           => 'PayWise',
            'company_code'           => '',     // if set, self-registration requires this code
            'working_days_per_month' => '22',
            'hours_per_day'          => '8',
            'shift_start'            => '08:00',
            'sss_rate'               => '0.05',   // employee share
            'sss_min_msc'            => '5000',
            'sss_max_msc'            => '35000',
            'philhealth_rate'        => '0.025',  // employee share
            'philhealth_min_base'    => '10000',
            'philhealth_max_base'    => '100000',
            'pagibig_rate'           => '0.02',
            'pagibig_max_base'       => '10000',
            // Monthly withholding tax table: tax = base + (taxable - over) * rate
            'tax_brackets'           => json_encode([
                ['over' => 0,      'base' => 0,         'rate' => 0],
                ['over' => 20833,  'base' => 0,         'rate' => 0.15],
                ['over' => 33333,  'base' => 1875,      'rate' => 0.20],
                ['over' => 66667,  'base' => 8541.80,   'rate' => 0.25],
                ['over' => 166667, 'base' => 33541.80,  'rate' => 0.30],
                ['over' => 666667, 'base' => 183541.80, 'rate' => 0.35],
            ]),
        ];
    }

    public static function get(string $key, $default = null)
    {
        $row = static::find($key);
        if ($row && $row->value !== null && $row->value !== '') {
            return $row->value;
        }

        return static::defaults()[$key] ?? $default;
    }

    public static function put(string $key, $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => (string) $value]);
    }
}
