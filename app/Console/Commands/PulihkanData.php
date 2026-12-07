<?php

namespace App\Console\Commands;

use App\Models\Soal;
use App\Models\User;
use Database\Seeders\AkunSeeder;
use Database\Seeders\SoalKelasSeeder;
use Database\Seeders\SoalSeeder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Memulihkan akun admin/pemain demo dan 180 soal bawaan (kelas 1-6 x level 1-3 x 10 soal)
 * TANPA menghapus data yang sudah ada. Aman dijalankan berulang kali.
 *
 *   php artisan satria:pulihkan
 */
class PulihkanData extends Command
{
    protected $signature = 'satria:pulihkan';

    protected $description = 'Pulihkan skema, akun admin/pemain demo, dan 180 soal bawaan tanpa menghapus data';

    public function handle(): int
    {
        try {
            DB::connection()->getPdo();
        } catch (\Throwable $e) {
            $nama = config('database.default');
            $this->error('Tidak bisa terhubung ke database: '.$e->getMessage());
            $this->line('Pastikan MySQL (XAMPP) sudah Start dan database "'
                .config("database.connections.$nama.database").'" sudah dibuat.');

            return self::FAILURE;
        }

        $this->info('[1/3] Menjalankan migration yang tertunda...');
        $this->call('migrate', ['--force' => true]);

        $this->info('[2/3] Memulihkan akun admin dan pemain demo...');
        $this->call('db:seed', ['--class' => AkunSeeder::class, '--force' => true]);

        $this->info('[3/3] Memulihkan soal bawaan (tidak menduplikasi soal yang sudah ada)...');
        $this->call('db:seed', ['--class' => SoalSeeder::class, '--force' => true]);
        $this->call('db:seed', ['--class' => SoalKelasSeeder::class, '--force' => true]);

        return $this->laporan();
    }

    private function laporan(): int
    {
        $this->newLine();
        $this->info('=== Akun ===');
        $this->table(
            ['Email', 'Nama', 'Role', 'Kelas'],
            User::orderBy('role')->orderBy('id')->get(['email', 'name', 'role', 'kelas'])->toArray()
        );

        $this->info('=== Soal per kelas dan level (target 10 soal) ===');
        $baris = [];
        $kurang = 0;
        $jumlah = Soal::query()
            ->selectRaw('kelas, level, count(*) as jumlah')
            ->groupBy('kelas', 'level')
            ->get()
            ->mapWithKeys(fn ($r) => [$r->kelas.'-'.$r->level => (int) $r->jumlah]);

        for ($kelas = 1; $kelas <= 6; $kelas++) {
            $isi = ["Kelas $kelas"];
            for ($level = 1; $level <= 3; $level++) {
                $n = $jumlah->get($kelas.'-'.$level, 0);
                $kurang += $n < 10 ? 1 : 0;
                $isi[] = $n;
            }
            $baris[] = $isi;
        }
        $this->table(['Kelas', 'Level 1', 'Level 2', 'Level 3'], $baris);
        $this->line('Total soal: '.Soal::count());

        if ($kurang > 0) {
            $this->warn("Ada $kurang kelompok kelas-level dengan soal kurang dari 10.");

            return self::FAILURE;
        }

        $this->info('Selesai. Admin: admin@satria.test / admin123');

        return self::SUCCESS;
    }
}
