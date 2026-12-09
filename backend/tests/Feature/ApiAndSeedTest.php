<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiAndSeedTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_seeded_users_and_roles_exist(): void
    {
        $this->assertTrue(User::where('email', 'superadmin@app.com')->first()->hasRole('super_admin'));
        $this->assertTrue(User::where('email', 'school@app.com')->first()->hasRole('school_admin'));
        $this->assertTrue(User::where('email', 'teacher@app.com')->first()->hasRole('teacher'));
        $this->assertTrue(User::where('email', 'parent@app.com')->first()->hasRole('parent'));
    }

    public function test_parent_jwt_login_and_verified_endpoints(): void
    {
        $login = $this->postJson('/api/auth/login', [
            'email' => 'parent@app.com',
            'password' => 'password',
        ]);

        $login->assertOk()->assertJsonStructure(['access_token', 'user' => ['api_modules', 'children']]);
        $token = $login->json('access_token');

        $headers = ['Authorization' => "Bearer {$token}"];

        $this->getJson('/api/verified/me', $headers)->assertOk();
        $this->getJson('/api/verified/modules', $headers)->assertOk()->assertJsonPath('data.live_tracking', true);
        $this->getJson('/api/verified/bus-tracking', $headers)->assertOk()->assertJsonStructure(['data' => ['vehicle', 'route', 'latest_gps']]);
        $this->getJson('/api/verified/attendance', $headers)->assertOk();
        $this->getJson('/api/verified/homework', $headers)->assertOk();
        $this->getJson('/api/verified/fees', $headers)->assertOk();
    }

    public function test_otp_login_flow(): void
    {
        $otpRes = $this->postJson('/api/auth/send-otp', ['identifier' => 'teacher@app.com']);
        $otpRes->assertOk();
        $otp = $otpRes->json('demo_otp');

        $verify = $this->postJson('/api/auth/verify-otp', [
            'identifier' => 'teacher@app.com',
            'otp' => $otp,
        ]);

        $verify->assertOk()->assertJsonStructure(['access_token', 'user']);
    }

    public function test_hardware_biometric_and_gps_ingestion(): void
    {
        $this->postJson('/api/hardware/biometric-punch', [
            'device_serial' => 'BIO-ZK-9001',
            'biometric_user_id' => 'BIO-STU-001',
            'punch_type' => 'in',
        ])->assertCreated();

        $this->postJson('/api/hardware/gps-ping', [
            'device_imei' => '867530900012345',
            'latitude' => 30.2750,
            'longitude' => -97.7350,
            'speed_kmh' => 42.5,
        ])->assertCreated();
    }

    public function test_web_dashboards_render_for_all_web_roles(): void
    {
        foreach (['superadmin@app.com', 'school@app.com', 'teacher@app.com'] as $email) {
            $user = User::where('email', $email)->first();
            $this->actingAs($user)->get('/dashboard')->assertOk();
        }
    }

    public function test_new_erp_modules_web_and_api(): void
    {
        $schoolAdmin = User::where('email', 'school@app.com')->first();
        foreach (['/school/payroll', '/school/library', '/school/hostel-canteen', '/school/admissions', '/school/lms', '/school/homework', '/school/timetable', '/school/leaves', '/school/exams', '/school/reports', '/school/online-classes', '/school/quizzes', '/school/attendance', '/school/staff', '/school/masters', '/school/students', '/school/events', '/school/holidays', '/school/newsletters', '/school/ptm', '/school/vehicles', '/school/routes'] as $route) {
            $this->actingAs($schoolAdmin)->get($route)->assertOk();
        }
        $this->get('/admission')->assertOk();

        $login = $this->postJson('/api/auth/login', ['email' => 'parent@app.com', 'password' => 'password']);
        $headers = ['Authorization' => 'Bearer ' . $login->json('access_token')];

        $this->getJson('/api/verified/lms', $headers)->assertOk()->assertJsonStructure(['data' => ['online_classes', 'quizzes']]);
        $this->getJson('/api/verified/library', $headers)->assertOk();
        $this->getJson('/api/verified/hostel-canteen', $headers)->assertOk();
        $this->getJson('/api/verified/payroll', $headers)->assertOk();
    }
}
