{{-- Pesan galat satu kolom. Pakai ['nama' => 'email'] dan, bila perlu, ['bag' => 'namaBag']. --}}
@error($nama, $bag ?? 'default')
    <small class="galat-field" role="alert">{{ $message }}</small>
@enderror
