<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_awal_tampil_untuk_tamu(): void
    {
        $this->get('/')->assertOk()->assertSee('My Finance');
    }

    public function test_registrasi_membuat_akun_dan_kategori_bawaan(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Budi',
            'email' => 'budi@example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();

        $user = User::where('email', 'budi@example.com')->first();
        $this->assertNotNull($user);
        $this->assertNotSame('rahasia123', $user->password, 'Password harus disimpan sebagai hash.');
        $this->assertGreaterThan(0, Category::where('user_id', $user->id)->count());
    }

    public function test_registrasi_gagal_jika_email_sudah_dipakai(): void
    {
        User::factory()->create(['email' => 'dobel@example.com']);

        $this->post(route('register.store'), [
            'name' => 'Dobel',
            'email' => 'dobel@example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertSessionHasErrors('email');
    }

    public function test_login_berhasil_dan_gagal(): void
    {
        $user = User::factory()->create(['password' => 'rahasia123']);

        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'salah'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'rahasia123'])
            ->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_logout_mengakhiri_sesi(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_tamu_diarahkan_ke_login_saat_membuka_halaman_pribadi(): void
    {
        foreach (['dashboard', 'transactions.index', 'reports.index', 'budgets.index', 'goals.index', 'categories.index'] as $name) {
            $this->get(route($name))->assertRedirect(route('login'));
        }
    }

    public function test_pengguna_login_tidak_bisa_membuka_halaman_login(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('login'))->assertRedirect(route('dashboard'));
    }
}
