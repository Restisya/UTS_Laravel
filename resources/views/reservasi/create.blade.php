@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Tambah Reservasi</h2>

    @if ($errors->any())
      <div class="alert alert-danger">
        <ul>@foreach ($errors->all() as $err) <li>{{ $err }}</li> @endforeach</ul>
      </div>
    @endif

    <form action="{{ route('reservasi.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label for="id_customer" class="form-label">Customer</label>
        <select name="id_customer" id="id_customer" class="form-control" required>
            <option value="">-- Pilih Customer --</option>
            @foreach($customers as $customer)
                <option value="{{ $customer->id_customer }}">{{ $customer->nama }} - {{ $customer->no_hp }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label for="id_kamar" class="form-label">Kamar</label>
        <select name="id_kamar" id="id_kamar" class="form-control" required>
            <option value="">-- Pilih Kamar --</option>
            @foreach($kamars as $k)
                <option value="{{ $k->id_kamar }}">{{ $k->Nama_kamar }} - Rp {{ number_format($k->Harga,0,',','.') }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label for="tanggal_checkin" class="form-label">Tanggal Check-in</label>
        <input type="date" name="tanggal_checkin" id="tanggal_checkin" class="form-control" required>
    </div>

    <div class="mb-3">
        <label for="tanggal_checkout" class="form-label">Tanggal Check-out</label>
        <input type="date" name="tanggal_checkout" id="tanggal_checkout" class="form-control" required>
    </div>

    <div class="mb-3">
        <label for="total_harga" class="form-label">Total Harga</label>
        <input type="text" name="total_harga" id="total_harga" class="form-control" readonly>
    </div>

    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('reservasi.index') }}" class="btn btn-secondary">Batal</a>
</form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const kamarSelect = document.getElementById('id_kamar');
    const checkinInput = document.getElementById('tanggal_checkin');
    const checkoutInput = document.getElementById('tanggal_checkout');
    const totalInput = document.getElementById('total_harga');

    const kamarData = @json($kamars);

    function hitungTotal() {
        const idKamar = kamarSelect.value;
        const tglIn = new Date(checkinInput.value);
        const tglOut = new Date(checkoutInput.value);

        if (!idKamar || !checkinInput.value || !checkoutInput.value || tglOut <= tglIn) {
            totalInput.value = '';
            return;
        }

       const kamar = kamarData.find(k => k.id_kamar == parseInt(idKamar));
        if (!kamar) return;

        const lama = Math.max((tglOut - tglIn) / (1000 * 60 * 60 * 24), 1);
        totalInput.value = parseFloat(kamar.Harga) * lama;
    }

    kamarSelect.addEventListener('change', hitungTotal);
    checkinInput.addEventListener('change', hitungTotal);
    checkoutInput.addEventListener('change', hitungTotal);
});
</script>
@endsection
