{{-- Notifikasi sukses / galat dari session flash (with('sukses') / with('galat')) --}}
@if (session('galat') || session('sukses'))
    <div class="notif {{ session('galat') ? 'notif-galat' : 'notif-sukses' }}" role="status" id="notif">
        {{ session('galat') ?? session('sukses') }}
    </div>
    <script>
        setTimeout(function () {
            var n = document.getElementById('notif');
            if (n) n.classList.add('notif-hilang');
        }, 4000);
    </script>
@endif
