<?php

namespace Tests\Feature;

use App\Models\Soal;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AksesRoleTest extends TestCase
{
    use RefreshDatabase;

    private function soal(): Soal
    {
        return Soal::create([
            'kelas' => 4, 'level' => 1, 'kategori' => 0,
            'pertanyaan' => 'Ibu kota Indonesia?',
            'opsi_a' => 'Bandung', 'opsi_b' => 'Jakarta', 'opsi_c' => 'Surabaya', 'opsi_d' => 'Medan',
            'jawaban_benar' => 'B', 'penjelasan' => 'Jakarta.',
        ]);
    }

    public function test_skenario_1_tamu_membuka_halaman_terlindungi(): void
    {
        $this->get('/admin/soal')->assertRedirect('/masuk');
        $this->get('/admin/pemain')->assertRedirect('/masuk');
        $this->get('/main')->assertRedirect('/masuk');
        $this->delete('/admin/soal/'.$this->soal()->id)->assertRedirect('/masuk');
        $this->assertSame(1, Soal::count());
    }

    public function test_skenario_2_siswa_membuka_url_admin(): void
    {
        $siswa = User::factory()->create(['role' => 'user']);

        $this->actingAs($siswa)->get('/admin/soal')->assertForbidden();
        $this->actingAs($siswa)->get('/admin/soal/create')->assertForbidden();
        $this->actingAs($siswa)->get('/admin/pemain')->assertForbidden();
    }

    public function test_skenario_3_admin_menjalankan_aksi_yang_diizinkan(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get('/admin/soal')->assertOk();
        $this->actingAs($admin)->get('/admin/pemain')->assertOk();
        $this->actingAs($admin)->get('/main')->assertOk();
    }

    public function test_skenario_4_siswa_aksi_sensitif_lewat_url_langsung(): void
    {
        $siswa = User::factory()->create(['role' => 'user']);
        $korban = User::factory()->create(['role' => 'user']);
        $soal = $this->soal();

        $this->actingAs($siswa)->delete('/admin/soal/'.$soal->id)->assertForbidden();
        $this->actingAs($siswa)->put('/admin/soal/'.$soal->id, ['pertanyaan' => 'diubah'])->assertForbidden();
        $this->actingAs($siswa)->post('/admin/soal', ['pertanyaan' => 'baru'])->assertForbidden();
        $this->actingAs($siswa)->delete('/admin/pemain/'.$korban->id)->assertForbidden();

        $this->assertSame('Ibu kota Indonesia?', $soal->fresh()->pertanyaan);
        $this->assertSame(1, Soal::count());
        $this->assertNotNull($korban->fresh());
    }

    public function test_siswa_tidak_bisa_mengubah_profil_milik_siswa_lain(): void
    {
        $siswa = User::factory()->create(['role' => 'user', 'name' => 'Asli']);
        $lain = User::factory()->create(['role' => 'user', 'name' => 'Milik Lain']);

        // id/role pada permintaan diabaikan: yang berubah hanya akun yang sedang login
        $this->actingAs($siswa)->put('/pengaturan/profil', [
            'id' => $lain->id, 'role' => 'admin',
            'name' => 'Baru', 'sekolah' => 'SD 1', 'kelas' => '3', 'avatar' => 2,
        ])->assertRedirect();

        $this->assertSame('Baru', $siswa->fresh()->name);
        $this->assertSame('user', $siswa->fresh()->role);
        $this->assertSame('Milik Lain', $lain->fresh()->name);
    }

    public function test_masuk_satu_halaman_untuk_admin_dan_siswa(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'email' => 'a@x.id', 'password' => 'rahasia123']);
        $siswa = User::factory()->create(['role' => 'user', 'email' => 's@x.id', 'password' => 'rahasia123']);

        $this->post('/masuk', ['email' => 'a@x.id', 'password' => 'rahasia123'])->assertRedirect('/');
        $this->assertAuthenticatedAs($admin);
        $this->post('/keluar');

        $this->post('/masuk', ['email' => 's@x.id', 'password' => 'rahasia123'])->assertRedirect('/');
        $this->assertAuthenticatedAs($siswa);
    }

    public function test_masuk_hanya_butuh_email_dan_password(): void
    {
        $r = $this->post('/masuk', []);
        $r->assertSessionHasErrors(['email', 'password']);
        $this->assertSame('Email wajib diisi.', session('errors')->first('email'));

        $this->post('/masuk', ['email' => 'salah@x.id', 'password' => 'xxx'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_halaman_masuk_tanpa_tautan_admin_dan_alamat_lama_dialihkan(): void
    {
        $html = $this->get('/masuk')->assertOk()->getContent();
        $this->assertStringNotContainsString('Masuk sebagai admin', $html);
        $this->assertStringNotContainsString('name="sekolah"', $html);
        $this->assertStringContainsString('data-aturan="wajib email"', $html);

        $this->get('/admin/masuk')->assertRedirect('/masuk');
    }

    public function test_halaman_detail_soal_hanya_untuk_admin(): void
    {
        $soal = $this->soal();
        $admin = User::factory()->create(['role' => 'admin']);
        $siswa = User::factory()->create(['role' => 'user']);

        $this->get('/admin/soal/'.$soal->id)->assertRedirect('/masuk');
        $this->actingAs($siswa)->get('/admin/soal/'.$soal->id)->assertForbidden();
        $this->actingAs($admin)->get('/admin/soal/'.$soal->id)
            ->assertOk()
            ->assertSee('Ibu kota Indonesia?')
            ->assertSee('Jakarta')
            ->assertSee('(jawaban benar)', false);
        $this->actingAs($admin)->get('/admin/soal/999999')->assertNotFound();
    }
}
