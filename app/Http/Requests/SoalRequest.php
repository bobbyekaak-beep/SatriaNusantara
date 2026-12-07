<?php

namespace App\Http\Requests;

use App\Support\Pesan;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi form tambah/ubah soal (dipakai AdminSoalController@store dan @update).
 */
class SoalRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Pembatasan akses sudah ditangani middleware "auth" + "admin" pada route
        return true;
    }

    public function rules(): array
    {
        return [
            // 'bail' = berhenti di aturan pertama yang gagal, jadi satu field hanya menampilkan satu pesan.
            // Batas max cocok dengan migration create_soal_table: pertanyaan 255, opsi 100, penjelasan 300.
            'kelas' => ['bail', 'required', 'integer', 'min:1', 'max:6'],
            'level' => ['bail', 'required', 'integer', 'between:1,3'],
            'kategori' => ['bail', 'required', 'integer', 'between:0,4'],
            'pertanyaan' => ['bail', 'required', 'string', 'max:255'],
            'opsi_a' => ['bail', 'required', 'string', 'max:100'],
            'opsi_b' => ['bail', 'required', 'string', 'max:100', 'different:opsi_a'],
            'opsi_c' => ['bail', 'required', 'string', 'max:100', 'different:opsi_a', 'different:opsi_b'],
            'opsi_d' => ['bail', 'required', 'string', 'max:100', 'different:opsi_a', 'different:opsi_b', 'different:opsi_c'],
            'jawaban_benar' => ['bail', 'required', 'in:A,B,C,D'],
            'penjelasan' => ['bail', 'required', 'string', 'max:300'],
        ];
    }

    public function messages(): array
    {
        // Pesan kustom per field (kunci "field.aturan") ditimpa di atas pesan umum Pesan::pesan().
        $pesan = [
            'kelas.required' => 'Kelas harus angka antara 1 dan 6.',
            'kelas.integer'  => 'Kelas harus angka antara 1 dan 6.',
            'kelas.min'      => 'Kelas harus angka antara 1 dan 6.',
            'kelas.max'      => 'Kelas harus angka antara 1 dan 6.',

            'level.required' => 'Level harus dipilih.',
            'level.integer'  => 'Level harus angka antara 1 dan 3.',
            'level.between'  => 'Level harus angka antara 1 dan 3.',

            'kategori.required' => 'Kategori harus dipilih.',
            'kategori.integer'  => 'Kategori harus angka antara 0 dan 4. Pilih dari daftar yang tersedia.',
            'kategori.between'  => 'Kategori harus angka antara 0 dan 4. Pilih dari daftar yang tersedia.',

            'pertanyaan.required' => 'Pertanyaan harus diisi, maksimal 255 karakter.',
            'pertanyaan.string'   => 'Pertanyaan harus berupa teks.',
            'pertanyaan.max'      => 'Pertanyaan harus diisi, maksimal 255 karakter.',

            'jawaban_benar.required' => 'Jawaban benar harus A, B, C, atau D.',
            'jawaban_benar.in'       => 'Jawaban benar harus A, B, C, atau D.',

            'penjelasan.required' => 'Penjelasan harus diisi, maksimal 300 karakter.',
            'penjelasan.string'   => 'Penjelasan harus berupa teks.',
            'penjelasan.max'      => 'Penjelasan harus diisi, maksimal 300 karakter.',
        ];

        // Kunci pesan untuk tiap opsi: opsi_a.required, opsi_b.required, dst.
        foreach (['a', 'b', 'c', 'd'] as $h) {
            $huruf = strtoupper($h);
            $pesan["opsi_$h.required"] = "Pilihan jawaban $huruf harus diisi, maksimal 100 karakter.";
            $pesan["opsi_$h.string"]   = "Pilihan jawaban $huruf harus berupa teks.";
            $pesan["opsi_$h.max"]      = "Pilihan jawaban $huruf harus diisi, maksimal 100 karakter.";
            $pesan["opsi_$h.different"] = "Pilihan jawaban $huruf tidak boleh sama dengan pilihan lain.";
        }

        return array_merge(Pesan::pesan(), $pesan);
    }

    public function attributes(): array
    {
        return Pesan::atribut();
    }
}
