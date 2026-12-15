<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get(route('profile.edit'))->assertRedirect(route('login'));
    }

    public function test_halaman_profil_menampilkan_data_pengguna(): void
    {
        $user = User::factory()->create(['name' => 'Budi Santoso', 'email' => 'budi@example.com']);

        $this->actingAs($user)->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertSee('budi@example.com');
    }

    public function test_mengubah_nama_dan_email(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->put(route('profile.update'), [
            'name' => 'Nama Baru',
            'email' => 'baru@example.com',
        ])->assertRedirect(route('profile.edit'));

        $user->refresh();
        $this->assertSame('Nama Baru', $user->name);
        $this->assertSame('baru@example.com', $user->email);
    }

    public function test_email_yang_sudah_dipakai_pengguna_lain_ditolak(): void
    {
        User::factory()->create(['email' => 'dipakai@example.com']);
        $user = User::factory()->create();

        $this->actingAs($user)->put(route('profile.update'), [
            'name' => 'Tes',
            'email' => 'dipakai@example.com',
        ])->assertSessionHasErrors('email');
    }

    public function test_boleh_menyimpan_email_sendiri_tanpa_perubahan(): void
    {
        $user = User::factory()->create(['email' => 'saya@example.com']);

        $this->actingAs($user)->put(route('profile.update'), [
            'name' => 'Nama Lain',
            'email' => 'saya@example.com',
        ])->assertSessionHasNoErrors();

        $this->assertSame('Nama Lain', $user->fresh()->name);
    }

    public function test_validasi_profil_menolak_input_kosong_atau_salah(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->put(route('profile.update'), ['name' => '', 'email' => 'bukan-email'])
            ->assertSessionHasErrors(['name', 'email']);
    }

    public function test_mengganti_password_dengan_password_saat_ini_yang_benar(): void
    {
        $user = User::factory()->create(['password' => 'lama12345']);

        $this->actingAs($user)->put(route('profile.password'), [
            'current_password' => 'lama12345',
            'password' => 'baru12345',
            'password_confirmation' => 'baru12345',
        ])->assertRedirect(route('profile.edit'))->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('baru12345', $user->fresh()->password));
    }

    public function test_ganti_password_ditolak_jika_password_saat_ini_salah(): void
    {
        $user = User::factory()->create(['password' => 'lama12345']);

        $this->actingAs($user)->put(route('profile.password'), [
            'current_password' => 'salah',
            'password' => 'baru12345',
            'password_confirmation' => 'baru12345',
        ])->assertSessionHasErrors('current_password');

        $this->assertTrue(Hash::check('lama12345', $user->fresh()->password));
    }

    public function test_ganti_password_ditolak_jika_konfirmasi_tidak_cocok_atau_terlalu_pendek(): void
    {
        $user = User::factory()->create(['password' => 'lama12345']);

        $this->actingAs($user)->put(route('profile.password'), [
            'current_password' => 'lama12345',
            'password' => 'baru12345',
            'password_confirmation' => 'beda12345',
        ])->assertSessionHasErrors('password');

        $this->actingAs($user)->put(route('profile.password'), [
            'current_password' => 'lama12345',
            'password' => 'pendek',
            'password_confirmation' => 'pendek',
        ])->assertSessionHasErrors('password');
    }
}
