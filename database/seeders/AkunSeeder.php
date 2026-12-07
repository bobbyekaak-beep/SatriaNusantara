<?php

namespace Database\Seeders;

use App\Models\RiwayatSkor;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Akun demo:
 *  - admin  : admin@satria.test  / admin123
 *  - pemain : rafi@satria.test / rafi123, dinda@satria.test / dinda123, bima@satria.test / bima123
 */
class AkunSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@satria.test'],
            [
                'name' => 'Admin Satria',
                'sekolah' => 'Pengelola Game',
                'kelas' => 6,
                'avatar' => 3,
                'role' => 'admin',
                'password' => 'admin123',
                'skor' => 0,
                'level_terbuka' => 3,   // admin: semua level terbuka (progres tidak disimpan)
            ]
        );

        $pemain = [
            ['Rafi', 'rafi@satria.test', 'SMP Negeri 1 Malang', 1, 1850, 3, 'rafi123', 6],
            ['Dinda', 'dinda@satria.test', 'SMP Negeri 2 Malang', 2, 1620, 2, 'dinda123', 5],
            ['Bima', 'bima@satria.test', 'SMP Negeri 3 Malang', 3, 1400, 2, 'bima123', 4],
        ];

        foreach ($pemain as [$nama, $email, $sekolah, $avatar, $skor, $levelTerbuka, $sandi, $kelas]) {
            // firstOrCreate: akun yang sudah ada TIDAK ditimpa (skor/progres pemain aman)
            $user = User::firstOrCreate(
                ['email' => $email],
                [
                    'name' => $nama,
                    'sekolah' => $sekolah,
                    'kelas' => $kelas,
                    'avatar' => $avatar,
                    'role' => 'user',
                    'password' => $sandi,
                    'skor' => $skor,
                    'level_terbuka' => $levelTerbuka,
                ]
            );

            // Riwayat contoh hanya untuk akun yang baru dibuat
            if ($user->wasRecentlyCreated) {
                $selesai = $levelTerbuka - 1;
                for ($level = 1; $level <= $selesai; $level++) {
                    RiwayatSkor::create([
                        'user_id' => $user->id,
                        'level' => $level,
                        'benar' => 10,
                        'skor' => intdiv($skor, max(1, $selesai)),
                        'naik' => true,
                    ]);
                }
            }
        }
    }
}
