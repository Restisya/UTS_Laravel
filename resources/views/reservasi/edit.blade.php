@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Reservasi</h2>

    @if ($errors->any())
      <div class="alert alert-danger">
        <ul>@foreach ($errors->all() as $err) <li>{{ $err }}</li> @endforeach</ul>
      </div>
    @endif

    <form action="{{ route('reservasi.update', ['reservasi' => $reservasi->id_reservasi]) }}" method="POST" id="formReservasi">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Customer</label>
            <select name="id_customer" class="form-control" required>
                <option value="">-- Pilih Customer --</option>
                @foreach($customer as $c)
               <option value="{{ $c->id_customer }}" @if($c->id_customer == $reservasi->id_customer) selected @endif>{{ $c->nama }} - {{ $c->no_hp }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Kamar</label>
            <select name="id_kamar" id="kamarSelect" class="form-control" required>
                <option value="">-- Pilih Kamar --</option>
                @foreach($kamar as $k)
               <option value="{{ $k->id_kamar }}" data-harga="{{ $k->Harga }}" @if($k->id_kamar == $reservasi->id_kamar) selected @endif>
                    {{ $k->Nama_kamar }} — Rp {{ number_format($k->Harga,0,',','.') }}
                </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Check-in</label>
            <input type="date" name="tanggal_checkin" id="checkIn" class="form-control" 
             value="{{ $reservasi->check_in ? $reservasi->check_in->format('Y-m-d') : '' }}" required>
        </div>

        <div class="mb-3">
            <label>Check-out</label>
            <input type="date" name="tanggal_checkout" id="checkOut" class="form-control" 
            value="{{ $reservasi->check_out ? $reservasi->check_out->format('Y-m-d') : '' }}" required>
        </div>

        <div class="mb-3">
            <label>Total Harga</label>
            <input type="text" id="totalHargaDisplay" class="form-control" readonly value="Rp {{ number_format($reservasi->total_harga,0,',','.') }}">
            <input type="hidden" name="total_harga" id="totalHarga" value="{{ $reservasi->total_harga }}">
        </div>

        <button class="btn btn-primary">Update</button>
        <a href="{{ route('reservasi.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function(){
    const kamarSelect = document.getElementById('kamarSelect');
    const checkIn = document.getElementById('tanggal_checkin');
    const checkOut = document.getElementById('tanggal_checkout');
    const totalHargaDisplay = document.getElementById('totalHargaDisplay');
    const totalHargaHidden = document.getElementById('totalHarga');

    function rupiah(number){
        return new Intl.NumberFormat('id-ID').format(number);
    }

    function calculate(){
        const kamarOpt = kamarSelect.selectedOptions[0];
        if(!kamarOpt || !kamarOpt.dataset.harga) return setTotal(0);

        const harga = parseFloat(kamarOpt.dataset.harga) || 0;
        if(!checkIn.value || !checkOut.value){
            return setTotal(0);
        }
        const d1 = new Date(checkIn.value);
        const d2 = new Date(checkOut.value);
        if(d2 <= d1){
            setTotal(0);
            return;
        }
        const diffTime = d2 - d1;
        const diffDays = diffTime / (1000 * 60 * 60 * 24);
        const total = diffDays * harga;
        setTotal(total);
    }

    function setTotal(val){
        totalHargaHidden.value = val;
        totalHargaDisplay.value = val ? 'Rp ' + rupiah(val) : '';
    }

    kamarSelect.addEventListener('change', calculate);
    checkIn.addEventListener('change', calculate);
    checkOut.addEventListener('change', calculate);
});
</script>
@endsection
