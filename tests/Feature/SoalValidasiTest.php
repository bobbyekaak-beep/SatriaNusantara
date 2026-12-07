<?php

namespace Tests\Feature;

use App\Models\Soal;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SoalValidasiTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function dataValid(array $ubah = []): array
    {
        return array_merge([
            'kelas' => 4, 'level' => 1, 'kategori' => 0,
            'pertanyaan' => 'Ibu kota negara Indonesia adalah…',
            'opsi_a' => 'Bandung', 'opsi_b' => 'Jakarta', 'opsi_c' => 'Surabaya', 'opsi_d' => 'Medan',
            'jawaban_benar' => 'B',
            'penjelasan' => 'Jakarta adalah ibu kota Indonesia.',
        ], $ubah);
    }

    public function test_skenario_1_form_kosong(): void
    {
        $r = $this->actingAs($this->admin())->post('/admin/soal', []);
        $r->assertSessionHasErrors(['pertanyaan', 'opsi_a', 'opsi_b', 'opsi_c', 'opsi_d', 'jawaban_benar', 'penjelasan']);
        $this->assertSame('Pertanyaan harus diisi, maksimal 255 karakter.', session('errors')->first('pertanyaan'));
        $this->assertSame('Pilihan jawaban A harus diisi, maksimal 100 karakter.', session('errors')->first('opsi_a'));
        $this->assertSame('Jawaban benar harus A, B, C, atau D.', session('errors')->first('jawaban_benar'));
        $this->assertSame(0, Soal::count());
    }

    public function test_skenario_2_opsi_c_kosong_isian_lain_tetap(): void
    {
        $r = $this->actingAs($this->admin())->from('/admin/soal/create')
            ->post('/admin/soal', $this->dataValid(['opsi_c' => '']));
        $r->assertRedirect('/admin/soal/create');
        $r->assertSessionHasErrors('opsi_c');
        $this->assertSame('Pilihan jawaban C harus diisi, maksimal 100 karakter.', session('errors')->first('opsi_c'));
        $this->assertSame('Bandung', session()->getOldInput('opsi_a'));
        $this->assertSame('B', session()->getOldInput('jawaban_benar'));

        $html = $this->actingAs($this->admin())->withSession(['_old_input' => session()->getOldInput(), 'errors' => session('errors')])
            ->get('/admin/soal/create')->getContent();
        $this->assertStringContainsString('value="Bandung"', $html);
    }

    public function test_skenario_3_jawaban_benar_diubah_menjadi_E(): void
    {
        $r = $this->actingAs($this->admin())->post('/admin/soal', $this->dataValid(['jawaban_benar' => 'E']));
        $r->assertSessionHasErrors('jawaban_benar');
        $this->assertSame('Jawaban benar harus A, B, C, atau D.', session('errors')->first('jawaban_benar'));
        $this->assertSame(0, Soal::count());
    }

    public function test_skenario_4_kelas_7_dan_huruf(): void
    {
        foreach (['7', '0', 'enam', 'abc'] as $nilai) {
            $r = $this->actingAs($this->admin())->post('/admin/soal', $this->dataValid(['kelas' => $nilai]));
            $r->assertSessionHasErrors('kelas');
            $this->assertSame('Kelas harus angka antara 1 dan 6.', session('errors')->first('kelas'));
        }
        $this->assertSame(0, Soal::count());
    }

    public function test_batas_panjang_opsi_100_dan_pertanyaan_255(): void
    {
        $r = $this->actingAs($this->admin())->post('/admin/soal', $this->dataValid([
            'opsi_d' => str_repeat('x', 101), 'pertanyaan' => str_repeat('p', 256),
        ]));
        $r->assertSessionHasErrors(['opsi_d', 'pertanyaan']);
        $r = $this->actingAs($this->admin())->post('/admin/soal', $this->dataValid([
            'opsi_d' => str_repeat('x', 100), 'pertanyaan' => str_repeat('p', 255),
        ]));
        $r->assertSessionHasNoErrors();
    }

    public function test_create_dan_read_soal_valid(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->post('/admin/soal', $this->dataValid())->assertRedirect('/admin/soal');
        $soal = Soal::first();
        $this->assertSame('Jakarta', $soal->teks_benar);
        $this->assertSame(['Bandung', 'Surabaya', 'Medan'], $soal->teks_pengecoh);
        $this->actingAs($admin)->get('/admin/soal')->assertOk()->assertSee('B. Jakarta');
    }
}
