<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /** Daftar avatar: nomor => nama (file: public/img/avatar/avatar-{nomor}.png) */
    public const DAFTAR_AVATAR = [
        1 => 'Rafi',
        2 => 'Dinda',
        3 => 'Pemuda Jawa',
        4 => 'Gadis Bali',
        5 => 'Anak Papua',
        6 => 'Gadis Minang',
        7 => 'Pemuda Bugis',
        8 => 'Gadis berhijab',
    ];

    public const TINGKAT = ['Petualang Nusantara', 'Satria Muda', 'Pahlawan Nusantara'];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'sekolah',
        'kelas',
        'avatar',
        'role',
        'skor',
        'level_terbuka',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'kelas' => 'integer',
            'skor' => 'integer',
            'level_terbuka' => 'integer',
            'avatar' => 'integer',
        ];
    }

    public function riwayat(): HasMany
    {
        return $this->hasMany(RiwayatSkor::class);
    }

    public function adalahAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /** Jumlah level berbeda yang sudah berhasil diselesaikan (0-3). */
    public function levelSelesai(): int
    {
        // Admin: semua level & perlengkapan sudah terbuka (tingkat penuh)
        if ($this->adalahAdmin()) {
            return 3;
        }

        return (int) $this->riwayat()->where('naik', true)->distinct()->count('level');
    }

    public function namaTingkat(): string
    {
        $terbuka = $this->adalahAdmin() ? 3 : (int) $this->level_terbuka;
        $indeks = min(3, max(1, $terbuka)) - 1;

        return self::TINGKAT[$indeks];
    }

    /** Nama sekolah yang sudah pernah dipakai (saran isian "Asal sekolah"). */
    public static function daftarSekolah(): array
    {
        return static::query()
            ->where('role', 'user')
            ->where('sekolah', '!=', '')
            ->distinct()
            ->orderBy('sekolah')
            ->pluck('sekolah')
            ->all();
    }

    /** Bentuk daftar avatar untuk komponen pilih-avatar. */
    public static function daftarAvatar(): array
    {
        $hasil = [];
        foreach (self::DAFTAR_AVATAR as $nomor => $nama) {
            $hasil[] = ['nama' => $nama, 'file' => 'avatar-'.$nomor.'.png'];
        }

        return $hasil;
    }
}
