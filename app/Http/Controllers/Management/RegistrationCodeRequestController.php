<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\RegistrationCodeRequest as CodeRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class RegistrationCodeRequestController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'firstName' => ['required', 'string', 'max:255'],
            'lastName'  => ['required', 'string', 'max:255'],
            'workEmail' => ['required', 'email', 'max:255', Rule::unique('users', 'work_email')],
        ]);

        $codeRequest = DB::transaction(function () use ($data) {
            $existing = CodeRequest::where('work_email', $data['workEmail'])
                ->lockForUpdate()
                ->first();

            if ($existing) {
                return $existing;
            }

            return CodeRequest::create([
                'first_name' => $data['firstName'],
                'last_name'  => $data['lastName'],
                'work_email' => $data['workEmail'],
            ]);
        });

        return response()->json([
            'message' => 'Your request has been sent to HR. You can continue registration once HR provides your code.',
            'status'  => $codeRequest->status,
        ], 201);
    }

    public function index()
    {
        $requests = CodeRequest::latest()->paginate(20);

        return view('management.registration-code-requests', compact('requests'));
    }

    public function issue(CodeRequest $registrationCodeRequest)
    {
        $codeRequest = DB::transaction(function () use ($registrationCodeRequest) {
            $lockedRequest = CodeRequest::whereKey($registrationCodeRequest->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedRequest->status !== 'Pending') {
                return $lockedRequest;
            }

            do {
                $letters = '';
                for ($i = 0; $i < 4; $i++) {
                    $letters .= chr(random_int(65, 90));
                }

                $code = $letters . '-' . str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT);
            } while (CodeRequest::where('company_code', $code)->exists());

            $lockedRequest->update([
                'company_code' => $code,
                'status'       => 'Issued',
                'issued_at'    => now(),
            ]);

            return $lockedRequest;
        });

        if ($codeRequest->status === 'Pending') {
            return back()->with('error', 'The registration request is still pending. Please try again.');
        }

        return back()->with('status', "Company code {$codeRequest->company_code} issued. Share it with {$codeRequest->work_email}.");
    }
}
