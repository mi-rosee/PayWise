<?php

namespace Tests\Feature;

use App\Models\RegistrationCodeRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RegistrationCodeRequestTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
        ]);
        DB::purge('sqlite');

        $this->artisan('migrate:fresh');
    }

    public function test_hr_can_issue_a_code_and_the_requester_can_register_with_it_once(): void
    {
        $code = $this->issueCodeFor('new.employee@company.com');
        $this->assertMatchesRegularExpression('/^[A-Z]{4}-\d{4}$/', $code);

        Auth::logout();

        $this->postJson('/register', $this->registrationData('new.employee@company.com', $code))
            ->assertCreated();

        $this->assertDatabaseHas('registration_code_requests', [
            'work_email' => 'new.employee@company.com',
            'company_code' => $code,
            'status' => 'Registered',
        ]);

        $this->postJson('/register', $this->registrationData('another.employee@company.com', $code))
            ->assertUnprocessable();
    }

    public function test_an_issued_code_cannot_be_used_by_a_different_email(): void
    {
        $code = $this->issueCodeFor('requester@company.com');

        Auth::logout();

        $this->postJson('/register', $this->registrationData('someone.else@company.com', $code))
            ->assertUnprocessable()
            ->assertJsonPath('message', 'Invalid company code.');

        $this->assertDatabaseMissing('users', ['work_email' => 'someone.else@company.com']);
        $this->assertDatabaseHas('registration_code_requests', [
            'work_email' => 'requester@company.com',
            'status' => 'Issued',
        ]);
    }

    public function test_management_role_cannot_access_the_hr_request_inbox(): void
    {
        $manager = User::create([
            'first_name' => 'Payroll',
            'last_name' => 'Manager',
            'work_email' => 'manager@paywise.local',
            'company_code' => 'MGR-001',
            'role' => 'Management',
            'password' => Hash::make('Manager@123'),
        ]);

        $this->actingAs($manager)
            ->get(route('management.registration-code-requests'))
            ->assertForbidden();
    }

    private function issueCodeFor(string $email): string
    {
        $this->postJson('/registration-code-requests', [
            'firstName' => 'New',
            'lastName' => 'Employee',
            'workEmail' => $email,
        ])->assertCreated();

        $hr = User::create([
            'first_name' => 'HR',
            'last_name' => 'Manager',
            'work_email' => 'hr@paywise.local',
            'company_code' => 'HR-001',
            'role' => 'HR',
            'password' => Hash::make('Hr@12345'),
        ]);

        $codeRequest = RegistrationCodeRequest::where('work_email', $email)->firstOrFail();
        $this->actingAs($hr)
            ->post(route('management.registration-code-requests.issue', $codeRequest))
            ->assertRedirect();

        $this->actingAs($hr)
            ->get(route('management.registration-code-requests'))
            ->assertOk()
            ->assertSee($email);

        return $codeRequest->fresh()->company_code;
    }

    private function registrationData(string $email, string $code): array
    {
        return [
            'firstName' => 'New',
            'lastName' => 'Employee',
            'workEmail' => $email,
            'companyCode' => $code,
            'password' => 'Pass123!',
        ];
    }
}
