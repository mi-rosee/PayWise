<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function showAdminDashboard()
    {
        return view('admin.dashboard');
    }

    public function showEmployeeDashboard()
    {
        return view('employee.dashboard');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'firstName'   => ['required', 'string', 'max:255'],
            'lastName'    => ['required', 'string', 'max:255'],
            'workEmail'   => ['required', 'email', 'max:255', 'unique:users,work_email'],
            'companyCode' => ['nullable', 'string', 'max:255'],
            'role'        => ['nullable', 'string', 'max:255'],
            'password'    => ['required', 'string', 'min:8'],
        ]);

        $user = User::create([
            'first_name'   => $validated['firstName'],
            'last_name'    => $validated['lastName'],
            'work_email'   => $validated['workEmail'],
            'company_code' => $validated['companyCode'] ?? null,
            'role'         => $validated['role'] ?? 'Employee',
            'password'     => Hash::make($validated['password']),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        $isAdmin = in_array($user->role, ['HR / Admin', 'Payroll Admin', 'HR', 'Administrator']);

        if ($request->wantsJson()) {
            return response()->json([
                'message'  => 'Account created successfully.',
                'user'     => $user,
                'redirect' => $isAdmin ? route('admin.dashboard') : route('employee.dashboard'),
            ], 201);
        }

        return redirect($isAdmin ? route('admin.dashboard') : route('employee.dashboard'))
            ->with('status', 'Account created successfully.');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'identifier' => ['required', 'string'],
            'password'   => ['required', 'string'],
            'role_tab'   => ['nullable', 'string'],
        ]);

        $loginField = filter_var($credentials['identifier'], FILTER_VALIDATE_EMAIL)
            ? 'work_email'
            : 'id';

        $remember = $request->boolean('remember');

        if (! Auth::attempt([
            $loginField => $credentials['identifier'],
            'password'  => $credentials['password'],
        ], $remember)) {
            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Invalid email/ID or password.',
                ], 401);
            }

            return back()
                ->withInput($request->only('identifier', 'role_tab'))
                ->withErrors(['identifier' => 'Invalid email/ID or password.']);
        }

        $request->session()->regenerate();
        $user = Auth::user();

        $isAdmin = in_array($user->role, ['HR / Admin', 'Payroll Admin', 'HR', 'Administrator'])
            || ($credentials['role_tab'] ?? '') === 'HR / Admin';

        $redirectUrl = $isAdmin ? route('admin.dashboard') : route('employee.dashboard');

        if ($request->wantsJson()) {
            return response()->json([
                'message'  => 'Login successful.',
                'user'     => $user,
                'redirect' => $redirectUrl,
            ]);
        }

        return redirect($redirectUrl);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}