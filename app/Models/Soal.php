<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Soal extends Model
{
    protected $table = 'soal';

    /** Indeks kategori sama dengan indeks CAT di public/js/duel.js */
    public const KATEGORI = [
        0 => 'Pakaian adat',
        1 => 'Rumah adat',
        2 => 'Tarian daerah',
        3 => 'Alat musik',
        4 => 'Kuliner nusantara',
    ];

    /** Perlengkapan yang menguat saat soal kategori tersebut dijawab benar */
    public const PERLENGKAPAN = [
        0 => 'Caping Basunanda',
        1 => 'Kotang Antakusuma',
        2 => 'Tinju',
        3 => 'Terompah Padakacarma',
        4 => 'Kesaktian terbang',
    ];

    protected $fillable = [
        'kelas',
        'level',
        'kategori',
        'pertanyaan',
        'opsi_a',
        'opsi_b',
        'opsi_c',
        'opsi_d',
        'jawaban_benar',
        'penjelasan',
    ];

    protected function casts(): array
    {
        return [
            'kelas' => 'integer',
            'level' => 'integer',
            'kategori' => 'integer',
        ];
    }

    /** Teks dari opsi yang menjadi kunci jawaban (mis. jawaban_benar "B" -> isi opsi_b). */
    public function getTeksBenarAttribute(): string
    {
        return $this->{'opsi_'.strtolower($this->jawaban_benar)} ?? '';
    }

    /** Tiga opsi lain (pengecoh) selain kunci jawaban. */
    public function getTeksPengecohAttribute(): array
    {
        return collect(['A', 'B', 'C', 'D'])
            ->reject(fn ($h) => $h === $this->jawaban_benar)
            ->map(fn ($h) => $this->{'opsi_'.strtolower($h)})
            ->values()->all();
    }

    /**
     * Susun atribut soal dari format seeder (benar + 3 pengecoh).
     * Posisi kunci diputar A-D berdasarkan nomor urut agar tidak selalu "A".
     */
    public static function susunOpsi(string $benar, array $salah, int $urutan): array
    {
        $posisi = $urutan % 4;
        $opsi = $salah;
        array_splice($opsi, $posisi, 0, [$benar]);

        return [
            'opsi_a' => $opsi[0],
            'opsi_b' => $opsi[1],
            'opsi_c' => $opsi[2],
            'opsi_d' => $opsi[3],
            'jawaban_benar' => chr(65 + $posisi),
        ];
    }

    public function getNamaKategoriAttribute(): string
    {
        return self::KATEGORI[$this->kategori] ?? '-';
    }

    /** Pertanyaan tanpa tanda * (penanda cetak tebal di game). */
    public function getPertanyaanBersihAttribute(): string
    {
        return str_replace('*', '', $this->pertanyaan);
    }

    /**
     * Bentuk soal seperti array QL di public/js/duel.js:
     * [level][ [kategori, pertanyaan, [benar, salah1, salah2, salah3], penjelasan], ... ]
     * Mengembalikan null bila ada level/kategori yang soalnya kurang dari 2
     * (game lalu memakai soal bawaan di duel.js).
     */
    public static function untukGame(?int $kelas = null): ?array
    {
        $semua = static::query()
            ->when($kelas, fn ($q) => $q->where('kelas', $kelas))
            ->orderBy('id')->get()->groupBy('level');
        $hasil = [];

        foreach ([1, 2, 3] as $level) {
            $perLevel = $semua->get($level, collect());
            $baris = [];

            foreach (array_keys(self::KATEGORI) as $kategori) {
                $dalamKategori = $perLevel->where('kategori', $kategori);
                if ($dalamKategori->count() < 2) {
                    return null;
                }
                foreach ($dalamKategori as $s) {
                    $baris[] = [
                        $kategori,
                        $s->pertanyaan,
                        [$s->teks_benar, ...$s->teks_pengecoh],
                        $s->penjelasan,
                    ];
                }
            }

            $hasil[] = $baris;
        }

        return $hasil;
    }
}
