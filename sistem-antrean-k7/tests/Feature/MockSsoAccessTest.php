<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class MockSsoAccessTest extends TestCase
{
    public function test_login_page_is_public_and_renders_the_mock_sso_form(): void
    {
        $this->withoutVite()
            ->get(route('login'))
            ->assertOk()
            ->assertSee('Masuk petugas')
            ->assertSee('Kata sandi');
    }

    public function test_public_queue_display_does_not_require_authentication(): void
    {
        $this->withoutVite()
            ->get(route('display'))
            ->assertOk()
            ->assertSee('Display Antrean');
    }

    public function test_user_without_dashboard_role_is_forbidden(): void
    {
        $user = new User;
        $user->forceFill([
            'name' => 'Petugas Demo',
            'email' => 'registrasi@unisa.local',
            'role' => 'registration',
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->withoutVite()
            ->get(route('dashboard.doctor'))
            ->assertForbidden();
    }

    public function test_user_cannot_open_dashboard_for_another_role(): void
    {
        $user = new User;
        $user->forceFill([
            'name' => 'Petugas Demo',
            'email' => 'registrasi@unisa.local',
            'role' => 'registration',
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->get(route('dashboard.pharmacy'))
            ->assertForbidden();
    }

    public function test_registration_user_cannot_call_polyclinic_patients(): void
    {
        $user = new User;
        $user->forceFill([
            'name' => 'Petugas Demo',
            'email' => 'registrasi@unisa.local',
            'role' => 'registration',
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->post(route('queue.doctor.call'))
            ->assertForbidden();
    }

    public function test_doctor_cannot_create_registration_queue_data(): void
    {
        $user = new User;
        $user->forceFill([
            'name' => 'Dokter Demo',
            'email' => 'dokter@unisa.local',
            'role' => 'doctor',
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->post(route('queue.registration.visits.store'))
            ->assertForbidden();
    }
}
