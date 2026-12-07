{{-- Daftar pesan galat validasi server. Pakai ['bag' => 'namaBag'] untuk error bag bernama. --}}
@php $kantong = $errors->getBag($bag ?? 'default'); @endphp
@if ($kantong->any())
    <div class="galat-form" role="alert">
        <strong>Periksa kembali isianmu:</strong>
        <ul>
            @foreach ($kantong->all() as $pesan)
                <li>{{ $pesan }}</li>
            @endforeach
        </ul>
    </div>
@endif
