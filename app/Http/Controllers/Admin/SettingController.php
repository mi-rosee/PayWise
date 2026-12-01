<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SettingController extends Controller
{
    public function index()
    {
        $keys = array_keys(Setting::defaults());
        $values = [];
        foreach ($keys as $k) {
            $values[$k] = Setting::get($k);
        }
        // pretty-print the tax table for editing
        $values['tax_brackets'] = json_encode(json_decode($values['tax_brackets'], true), JSON_PRETTY_PRINT);

        return view('admin.settings', [
            'values' => $values,
            'users'  => User::orderBy('first_name')->get(),
            'roles'  => User::ASSIGNABLE_ROLES,
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'company_name'           => ['nullable', 'string', 'max:255'],
            'company_code'           => ['nullable', 'string', 'max:255'],
            'working_days_per_month' => ['required', 'numeric', 'between:1,31'],
            'hours_per_day'          => ['required', 'numeric', 'between:1,24'],
            'shift_start'            => ['required', 'date_format:H:i'],
            'sss_rate'               => ['required', 'numeric', 'between:0,1'],
            'sss_min_msc'            => ['required', 'numeric', 'min:0'],
            'sss_max_msc'            => ['required', 'numeric', 'min:0'],
            'philhealth_rate'        => ['required', 'numeric', 'between:0,1'],
            'philhealth_min_base'    => ['required', 'numeric', 'min:0'],
            'philhealth_max_base'    => ['required', 'numeric', 'min:0'],
            'pagibig_rate'           => ['required', 'numeric', 'between:0,1'],
            'pagibig_max_base'       => ['required', 'numeric', 'min:0'],
            'tax_brackets'           => ['required', function ($attr, $value, $fail) {
                $rows = json_decode($value, true);
                if (! is_array($rows) || ! $rows) {
                    return $fail('Tax brackets must be a valid JSON list.');
                }
                foreach ($rows as $r) {
                    if (! is_array($r) || ! isset($r['over'], $r['base'], $r['rate'])
                        || ! is_numeric($r['over']) || ! is_numeric($r['base']) || ! is_numeric($r['rate'])) {
                        return $fail('Each tax bracket needs numeric "over", "base" and "rate".');
                    }
                }
            }],
        ]);

        foreach ($data as $key => $value) {
            Setting::put($key, $key === 'tax_brackets' ? json_encode(json_decode($value, true)) : ($value ?? ''));
        }

        return back()->with('status', 'Settings saved.');
    }

    public function updateRole(Request $request, User $user)
    {
        $data = $request->validate(['role' => ['required', Rule::in(User::ASSIGNABLE_ROLES)]]);

        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot change your own role.');
        }
        $user->update(['role' => $data['role']]);

        return back()->with('status', "{$user->name} is now {$data['role']}.");
    }
}
