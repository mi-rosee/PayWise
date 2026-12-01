<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return Auth::check() ? redirect()->route(Auth::user()->homeRoute()) : view('auth.login');
    }

    public function showRegister()
    {
        return Auth::check() ? redirect()->route(Auth::user()->homeRoute()) : view('auth.register');
    }

    public function redirectHome()
    {
        return redirect()->route(Auth::user()->homeRoute());
    }

    /**
     * Public self-registration ALWAYS creates an Employee account.
     * (Letting the form choose its own role would let anyone make themselves an admin.)
     * Admins are created by the seeder or promoted in System Settings > Users & roles.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'firstName'   => ['required', 'string', 'max:255'],
            'lastName'    => ['required', 'string', 'max:255'],
            'workEmail'   => ['required', 'email', 'max:255', 'unique:users,work_email'],
            'companyCode' => ['nullable', 'string', 'max:255'],
            'password'    => ['required', 'string', 'min:8'],
        ]);

        $requiredCode = (string) Setting::get('company_code', '');
        if ($requiredCode !== '' && ! hash_equals($requiredCode, (string) ($validated['companyCode'] ?? ''))) {
            return $this->failRegister($request, 'Invalid company code.');
        }

        $user = DB::transaction(function () use ($validated) {
            $user = User::create([
                'first_name'   => $validated['firstName'],
                'last_name'    => $validated['lastName'],
                'work_email'   => $validated['workEmail'],
                'company_code' => $validated['companyCode'] ?? null,
                'role'         => 'Employee',
                'password'     => Hash::make($validated['password']),
            ]);
            $user->employee()->create(['employee_code' => Employee::nextCode()]);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        if ($request->wantsJson()) {
            return response()->json([
                'message'  => 'Account created successfully.',
                'user'     => $user,
                'redirect' => route('employee.dashboard'),
            ], 201);
        }

        return redirect()->route('employee.dashboard')->with('status', 'Account created successfully.');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'identifier' => ['required', 'string'],
            'password'   => ['required', 'string'],
            'role_tab'   => ['nullable', 'string'],
        ]);

        // "identifier" is either a work email or an Employee ID (e.g. EMP-00123)
        $identifier = trim($credentials['identifier']);
        if (filter_var($identifier, FILTER_VALIDATE_EMAIL)) {
            $email = $identifier;
        } else {
            $email = Employee::with('user')
                ->where('employee_code', strtoupper($identifier))
                ->first()?->user?->work_email;
        }

        $ok = $email && Auth::attempt([
            'work_email' => $email,
            'password'   => $credentials['password'],
        ], $request->boolean('remember'));

        if (! $ok) {
            return $this->failLogin($request, 'Invalid email/ID or password.');
        }

        $user = Auth::user();

        // Deactivated employees cannot sign in
        if ($user->employee && $user->employee->employment_status !== 'Active') {
            Auth::logout();
            return $this->failLogin($request, 'This account is inactive. Please contact HR.');
        }

        // The "HR / Admin" tab does NOT grant access; it only checks the account really has it.
        $isStaff = $user->isAdmin() || $user->isManagement();
        if (($credentials['role_tab'] ?? '') === 'HR / Admin' && ! $isStaff) {
            Auth::logout();
            return $this->failLogin($request, 'This account does not have HR / Admin access.');
        }

        $request->session()->regenerate();
        $redirect = route($user->homeRoute());

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Login successful.', 'user' => $user, 'redirect' => $redirect]);
        }

        return redirect()->intended($redirect);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function failLogin(Request $request, string $message)
    {
        if ($request->wantsJson()) {
            return response()->json(['message' => $message], 401);
        }

        return back()->withInput($request->only('identifier', 'role_tab'))->withErrors(['identifier' => $message]);
    }

    private function failRegister(Request $request, string $message)
    {
        if ($request->wantsJson()) {
            return response()->json(['message' => $message], 422);
        }

        return back()->withInput($request->except('password'))->withErrors(['companyCode' => $message]);
    }
}
