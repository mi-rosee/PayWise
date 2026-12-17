<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\RegistrationCodeRequest;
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
     * Public self-registration ALWAYS creates an Employee account in 'Pending' status.
     * HR or Admin must approve the account before the employee can sign in.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'firstName'   => ['required', 'string', 'max:255'],
            'lastName'    => ['required', 'string', 'max:255'],
            'workEmail'   => ['required', 'email', 'max:255', 'unique:users,work_email'],
            'companyCode' => ['nullable', 'string', 'max:255'],
            'password'    => ['required', 'string', 'min:8', 'regex:/[0-9]/', 'regex:/[^A-Za-z0-9]/'],
        ]);

        $requiredCode = (string) Setting::get('company_code', '');
        $providedCode = trim((string) ($validated['companyCode'] ?? ''));
        $user = DB::transaction(function () use ($validated, $requiredCode, $providedCode) {
            $knownCodeRequest = $providedCode === ''
                ? null
                : RegistrationCodeRequest::where('company_code', $providedCode)
                    ->lockForUpdate()
                    ->first();
            $codeRequest = $knownCodeRequest
                && $knownCodeRequest->status === 'Issued'
                && strcasecmp($knownCodeRequest->work_email, $validated['workEmail']) === 0
                    ? $knownCodeRequest
                    : null;

            if (($knownCodeRequest && ! $codeRequest)
                || ($requiredCode !== '' && ! hash_equals($requiredCode, $providedCode) && ! $codeRequest)) {
                return null;
            }

            $user = User::create([
                'first_name'   => $validated['firstName'],
                'last_name'    => $validated['lastName'],
                'work_email'   => $validated['workEmail'],
                'company_code' => $providedCode ?: null,
                'role'         => 'Employee',
                'password'     => Hash::make($validated['password']),
            ]);

            $user->employee()->create([
                'employee_code'     => Employee::nextCode(),
                'employment_status' => 'Pending',
            ]);

            if ($codeRequest) {
                $codeRequest->update([
                    'status'        => 'Registered',
                    'registered_at' => now(),
                ]);
            }

            return $user;
        });

        if (! $user) {
            return $this->failRegister($request, 'Invalid company code.');
        }

        if ($request->wantsJson()) {
            return response()->json([
                'message'  => 'Account created. Please wait for HR or Admin approval before signing in.',
                'user'     => $user,
                'redirect' => route('login'),
            ], 201);
        }

        return redirect()->route('login')
            ->with('status', 'Account registered! Please wait for HR or Admin approval before logging in.');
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

        // Block employees that are pending approval, denied, or inactive
        if ($user->employee && $user->employee->employment_status !== 'Active') {
            $status = $user->employee->employment_status;
            Auth::logout();

            if ($status === 'Pending') {
                return $this->failLogin($request, 'Your account is pending HR / Admin approval.');
            } elseif ($status === 'Denied') {
                return $this->failLogin($request, 'Your account registration was denied. Please contact HR.');
            } else {
                return $this->failLogin($request, 'This account is inactive. Please contact HR.');
            }
        }

        // Prevent role mismatch between the login toggle tab and the account role
        $isStaff = $user->isAdmin() || $user->isManagement();
        $roleTab = $credentials['role_tab'] ?? '';

        if ($roleTab === 'HR / Admin' && ! $isStaff) {
            Auth::logout();
            return $this->failLogin($request, 'This account does not have HR / Admin access.');
        } elseif ($roleTab === 'Employee' && $isStaff) {
            Auth::logout();
            return $this->failLogin($request, 'This is an HR / Admin account. Please switch to the HR / Admin tab to sign in.');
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