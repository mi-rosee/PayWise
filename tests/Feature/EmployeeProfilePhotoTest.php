<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EmployeeProfilePhotoTest extends TestCase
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
        Storage::fake('public');
    }

    public function test_employee_can_upload_and_replace_a_profile_picture(): void
    {
        $user = $this->employee();

        $this->actingAs($user)
            ->post(route('employee.profile.photo'), [
                'profile_photo' => $this->pngUpload(),
            ])
            ->assertRedirect()
            ->assertSessionHas('status', 'Profile picture updated.');

        $firstPath = $user->fresh()->profile_photo_path;
        $this->assertNotEmpty($firstPath);
        Storage::disk('public')->assertExists($firstPath);
        $this->actingAs($user->fresh())
            ->get(route('employee.profile'))
            ->assertOk()
            ->assertSee('profile-photo-preview')
            ->assertSee('storage/profile-photos');

        $this->actingAs($user->fresh())
            ->post(route('employee.profile.photo'), [
                'profile_photo' => $this->pngUpload(),
            ])
            ->assertRedirect();

        $secondPath = $user->fresh()->profile_photo_path;
        $this->assertNotSame($firstPath, $secondPath);
        Storage::disk('public')->assertMissing($firstPath);
        Storage::disk('public')->assertExists($secondPath);
    }

    public function test_non_image_files_are_rejected_without_changing_the_profile_photo(): void
    {
        $user = $this->employee();

        $this->actingAs($user)
            ->post(route('employee.profile.photo'), [
                'profile_photo' => UploadedFile::fake()->createWithContent('script.php', '<?php echo "no";'),
            ])
            ->assertSessionHasErrors('profile_photo');

        $this->assertNull($user->fresh()->profile_photo_path);
    }

    private function employee(): User
    {
        return User::create([
            'first_name' => 'Demo',
            'last_name' => 'Employee',
            'work_email' => 'employee@company.com',
            'company_code' => 'EMP-001',
            'role' => 'Employee',
            'password' => Hash::make('Password123!'),
        ]);
    }

    private function pngUpload(): UploadedFile
    {
        $contents = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/r9sAAAAASUVORK5CYII=', true);

        return UploadedFile::fake()->createWithContent('profile.png', $contents);
    }
}
