<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SoalRequest;
use App\Models\Soal;
use Illuminate\Http\Request;

/**
 * CRUD bank soal (khusus admin, dilindungi middleware auth + admin).
 */
class AdminSoalController extends Controller
{
    // READ (daftar)
    public function index(Request $request)
    {
        $level = (int) $request->query('level', 0);
        $kelas = (int) $request->query('kelas', 0);

        $query = Soal::query()->orderBy('kelas')->orderBy('level')->orderBy('kategori')->orderBy('id');
        if (in_array($level, [1, 2, 3], true)) {
            $query->where('level', $level);
        }
        if (in_array($kelas, [1, 2, 3, 4, 5, 6], true)) {
            $query->where('kelas', $kelas);
        }

        return view('admin.soal.index', [
            'daftarSoal' => $query->paginate(10)->withQueryString(),
            'level' => $level,
            'kelas' => $kelas,
            'jumlahPerKelas' => Soal::query()->selectRaw('kelas, count(*) as jumlah')->groupBy('kelas')->pluck('jumlah', 'kelas')->all(),
            'totalSoal' => Soal::count(),
            'gameMemakaiDb' => Soal::untukGame($kelas ?: null) !== null,
        ]);
    }

    // READ (detail satu soal)
    public function show(Soal $soal)
    {
        return view('admin.soal.show', ['soal' => $soal]);
    }

    // CREATE (form)
    public function create()
    {
        return view('admin.soal.form', [
            'soal' => new Soal(['kelas' => 4, 'level' => 1, 'kategori' => 0]),
        ]);
    }

    // CREATE (simpan)
    public function store(SoalRequest $request)
    {
        Soal::create($request->validated());

        return redirect()->route('admin.soal.index')->with('sukses', 'Soal berhasil ditambahkan.');
    }

    // UPDATE (form)
    public function edit(Soal $soal)
    {
        return view('admin.soal.form', ['soal' => $soal]);
    }

    // UPDATE (simpan)
    public function update(SoalRequest $request, Soal $soal)
    {
        $soal->update($request->validated());

        return redirect()->route('admin.soal.index')->with('sukses', 'Soal berhasil diperbarui.');
    }

    // DELETE
    public function destroy(Soal $soal)
    {
        $soal->delete();

        return redirect()->route('admin.soal.index')->with('sukses', 'Soal berhasil dihapus.');
    }
}
