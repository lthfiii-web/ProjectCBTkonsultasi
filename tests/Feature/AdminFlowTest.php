<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class AdminFlowTest extends TestCase
{
    public function test_admin_access_and_features(): void
    {
        $admin = User::where('role', 'admin')->first();
        if (! $admin) {
            $admin = User::create([
                'name' => 'Admin Konsultasi',
                'email' => 'admin.test@sekolah.sch.id',
                'role' => 'admin',
                'password' => 'Admin123!',
            ]);
        }

        $student = User::where('role', 'siswa')->first();

        // 1. Admin bisa mengakses dashboard admin
        $response = $this->actingAs($admin)->get('/admin/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Ringkasan');

        // 2. Admin bisa melihat daftar pengguna
        $response = $this->actingAs($admin)->get('/admin/pengguna');
        $response->assertStatus(200);
        $response->assertSee('Daftar Semua Akun');

        // 3. Admin bisa melihat monitoring konsultasi
        $response = $this->actingAs($admin)->get('/admin/konsultasi');
        $response->assertStatus(200);
        $response->assertSee('Seluruh Konsultasi Sekolah');

        // 4. Siswa dilarang masuk ke panel admin
        if ($student) {
            $response = $this->actingAs($student)->get('/admin/dashboard');
            $response->assertStatus(403);

            $response = $this->actingAs($student)->get('/admin/pengguna');
            $response->assertStatus(403);
        }

        // 5. Admin tidak bisa menghapus akun dirinya sendiri
        $response = $this->actingAs($admin)->delete("/admin/pengguna/{$admin->id}");
        $response->assertSessionHasErrors('error');
    }
}
