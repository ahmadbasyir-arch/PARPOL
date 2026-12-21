<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UmpegAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    private const TEST_PASSWORD = 'umpeg-test-password';

    public function test_admin_can_log_in_and_cannot_open_super_admin_dashboard(): void
    {
        User::factory()->create([
            'name' => 'Admin UMPEG',
            'email' => 'admin.ebmd@gmail.com',
            'password' => Hash::make(self::TEST_PASSWORD),
            'role' => 'umpeg_admin',
        ]);

        $this->post(route('umpeg.peminjaman.login.submit'), [
            'email' => 'admin.ebmd@gmail.com',
            'password' => self::TEST_PASSWORD,
        ])->assertRedirect(route('umpeg.admin.dashboard'));

        $this->assertAuthenticated();
        $this->get(route('umpeg.admin.dashboard'))->assertOk();
        $this->get(route('umpeg.super-admin.dashboard'))->assertForbidden();
        $this->get(route('portal.home'))
            ->assertOk()
            ->assertDontSee('Admin UMPEG')
            ->assertDontSee('Buka Dashboard')
            ->assertDontSee('Keluar (Logout)')
            ->assertSee(route('parpol.home'), false)
            ->assertSee(route('wasbang.index'), false)
            ->assertSee(route('umpeg.dashboard'), false);
    }

    public function test_super_admin_can_log_in_to_super_admin_dashboard(): void
    {
        User::factory()->create([
            'email' => 'superadmin.emd@gmail.com',
            'password' => Hash::make(self::TEST_PASSWORD),
            'role' => 'umpeg_super_admin',
        ]);

        $this->post(route('umpeg.peminjaman.login.submit'), [
            'email' => 'superadmin.emd@gmail.com',
            'password' => self::TEST_PASSWORD,
        ])->assertRedirect(route('umpeg.super-admin.dashboard'));

        $this->get(route('umpeg.super-admin.dashboard'))->assertOk();
    }

    public function test_guest_is_sent_to_umpeg_login_and_other_roles_are_rejected(): void
    {
        $this->get(route('umpeg.admin.dashboard'))
            ->assertRedirect(route('umpeg.peminjaman.login'));

        User::factory()->create([
            'email' => 'parpol@example.test',
            'password' => Hash::make('password123'),
            'role' => 'parpol',
        ]);

        $this->post(route('umpeg.peminjaman.login.submit'), [
            'email' => 'parpol@example.test',
            'password' => 'password123',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_logout_ends_the_umpeg_session(): void
    {
        $user = User::factory()->create([
            'email' => 'admin.ebmd@gmail.com',
            'role' => 'umpeg_admin',
        ]);

        $this->actingAs($user)
            ->post(route('umpeg.peminjaman.logout'))
            ->assertRedirect(route('umpeg.peminjaman.login'));

        $this->assertGuest();
    }
}
