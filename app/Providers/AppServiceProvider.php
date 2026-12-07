<?php

namespace App\Providers;

use App\Models\Soal;
use App\Models\User;
use Database\Seeders\AkunSeeder;
use Database\Seeders\SoalKelasSeeder;
use Database\Seeders\SoalSeeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->pulihkanSkemaLokal();
        $this->pulihkanDataKosong();
    }

    /**
     * Khusus lingkungan lokal: bila tabel `soal` / `users` di database masih versi
     * lama (kolom `kelas` belum ada), jalankan migration yang tertunda otomatis.
     * Mencegah error "Unknown column 'kelas'" bila lupa menjalankan php artisan migrate.
     */
    private function pulihkanSkemaLokal(): void
    {
        if (! $this->app->environment('local') || $this->app->runningInConsole()) {
            return;
        }

        try {
            $soalLama = Schema::hasTable('soal') && ! Schema::hasColumn('soal', 'kelas');
            $usersLama = Schema::hasTable('users') && ! Schema::hasColumn('users', 'kelas');

            if ($soalLama || $usersLama) {
                Artisan::call('migrate', ['--force' => true]);
            }
        } catch (\Throwable $e) {
            report($e);
        }
    }

    /**
     * Khusus lingkungan lokal: bila akun admin hilang, akun admin dan pemain demo dibuat
     * ulang; bila tabel soal kosong, 180 soal bawaan dimasukkan lagi. Data yang masih ada
     * tidak diubah atau dihapus.
     */
    private function pulihkanDataKosong(): void
    {
        if (! $this->app->environment('local') || $this->app->runningInConsole()) {
            return;
        }

        try {
            if (! Schema::hasTable('users') || ! Schema::hasColumn('users', 'role')
                || ! Schema::hasTable('riwayat_skor')) {
                return;
            }

            if (! User::where('role', 'admin')->exists()) {
                (new AkunSeeder)->run();
            }

            if (Schema::hasTable('soal') && Schema::hasColumn('soal', 'kelas') && ! Soal::query()->exists()) {
                (new SoalSeeder)->run();
                (new SoalKelasSeeder)->run();
            }
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
