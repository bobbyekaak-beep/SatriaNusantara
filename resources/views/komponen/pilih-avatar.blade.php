@php $pilih = (int) ($terpilih ?? 1); @endphp
<div class="avatar-daftar">
    @foreach ($avatar as $a)
        <label class="pilih-avatar">
            <input type="radio" name="avatar" value="{{ $loop->iteration }}" @checked($pilih === $loop->iteration)>
            <img src="{{ asset('img/avatar/' . $a['file']) }}" alt="{{ $a['nama'] }}" width="68" height="68">
        </label>
    @endforeach
</div>
