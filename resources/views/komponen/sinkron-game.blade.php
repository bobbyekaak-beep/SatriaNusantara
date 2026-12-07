{{-- Menyamakan state game di localStorage ('sn3') dengan data pemain dari database. --}}
@auth
    @php
        $u = auth()->user();
        $dataGame = [
            'id' => $u->id,
            'nama' => $u->name,
            'sekolah' => $u->sekolah,
            'avatar' => (int) $u->avatar,
            'skor' => (int) $u->skor,
            'level' => (int) $u->level_terbuka,
            'selesai3' => \App\Models\RiwayatSkor::where('user_id', $u->id)->where('level', 3)->where('naik', true)->exists(),
            'admin' => $u->adalahAdmin(),
        ];
    @endphp
    <script>
        (function () {
            var U = @json($dataGame);
            var S = null;
            try { S = JSON.parse(localStorage.getItem('sn3') || 'null'); } catch (e) {}
            if (U.admin) {
                // Admin: semua level terbuka, progres tidak disimpan (state dibuat ulang tiap halaman dibuka)
                S = { uid: U.id, n: U.nama, sc: U.sekolah, av: U.avatar, tot: 0, maxL: 3, fase: 'menu', fin3: 0 };
            } else if (!S || S.uid !== U.id) {
                S = { uid: U.id, n: U.nama, sc: U.sekolah, av: U.avatar, tot: U.skor, maxL: U.level, fase: 'menu', fin3: U.selesai3 ? 1 : 0 };
            } else {
                S.n = U.nama; S.sc = U.sekolah; S.av = U.avatar;
                S.tot = Math.max(S.tot || 0, U.skor);
                S.maxL = Math.max(S.maxL || 1, U.level);
                if (U.selesai3) S.fin3 = 1;
            }
            try { localStorage.setItem('sn3', JSON.stringify(S)); } catch (e) {}
        })();
    </script>
@else
    <script>
        try { localStorage.removeItem('sn3'); } catch (e) {}
    </script>
@endauth
