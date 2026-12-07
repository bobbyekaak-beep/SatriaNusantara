<?php

namespace App\Support;

/**
 * Pesan validasi berbahasa Indonesia yang dipakai bersama oleh semua form.
 */
class Pesan
{
    public static function pesan(): array
    {
        return [
            'required'         => ':attribute wajib diisi.',
            'string'           => ':attribute harus berupa teks.',
            'integer'          => ':attribute harus berupa angka bulat.',
            'boolean'          => ':attribute tidak valid.',
            'email'            => 'Format :attribute tidak valid.',
            'unique'           => ':attribute sudah dipakai.',
            'confirmed'        => 'Konfirmasi :attribute tidak cocok.',
            'in'               => ':attribute tidak valid.',
            'different'        => ':attribute tidak boleh sama dengan :other.',
            'current_password' => 'Password yang kamu masukkan salah.',
            'min.string'       => ':attribute minimal :min karakter.',
            'max.string'       => ':attribute maksimal :max karakter.',
            'kelas.required'   => 'Kelas wajib diisi dengan angka 1 sampai 6.',
            'kelas.regex'      => 'Kelas hanya boleh diisi angka 1 sampai 6 (bukan huruf, misalnya "enam").',
            'kelas.integer'    => 'Kelas hanya boleh diisi angka 1 sampai 6.',
            'kelas.min'        => 'Kelas hanya boleh diisi angka 1 sampai 6.',
            'kelas.max'        => 'Kelas hanya boleh diisi angka 1 sampai 6.',
            'kelas.between'    => 'Kelas hanya boleh diisi angka 1 sampai 6.',
            'between.numeric'  => ':attribute harus di antara :min dan :max.',
        ];
    }

    public static function atribut(): array
    {
        return [
            'name'            => 'Nama lengkap',
            'sekolah'         => 'Asal sekolah',
            'email'           => 'Email',
            'password'        => 'Password',
            'avatar'          => 'Avatar',
            'kelas'           => 'Kelas',
            'level'           => 'Level',
            'kategori'        => 'Kategori',
            'pertanyaan'      => 'Pertanyaan',
            'jawaban_benar'   => 'Jawaban benar',
            'opsi_a'          => 'Pilihan jawaban A',
            'opsi_b'          => 'Pilihan jawaban B',
            'opsi_c'          => 'Pilihan jawaban C',
            'opsi_d'          => 'Pilihan jawaban D',
            'penjelasan'      => 'Penjelasan',
            'benar'           => 'Jumlah benar',
            'skor'            => 'Skor',
            'naik'            => 'Status naik level',
        ];
    }
}
