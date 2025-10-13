@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Halaman Reservasi</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div>
        <a href="{{ route('reservasi.create') }}" class="btn btn-primary mb-3">+ Tambah Reservasi</a>
        <form action="{{ route('reservasi.index') }}" method="GET" class="mb-3 d-flex" style="gap:10px;">
                <input type="search" name="q" class="form-control" placeholder="Cari reservasi..." value="{{ request('q') }}">
                <button class="btn btn-success">Cari</button>
        </form>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama Customer</th>
                <th>No Hp</th>
                <th>Kamar</th>
                <th style="width: 120px;">Tanggal Checkin</th>
                <th style="width: 120px;">Tanggal Checkout</th>
                <th>Total Harga</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($reservasis as $r)
            <tr>
                <td>{{ $r->customer->nama }}</td>
                <td>{{ $r->customer->no_hp ?? '-' }}</td>
                <td>{{ $r->kamar->Nama_kamar }}</td>
                <td>{{ \Carbon\Carbon::parse($r->tanggal_checkin)->format('d-m-Y') }}</td>
                <td>{{ \Carbon\Carbon::parse($r->tanggal_checkout)->format('d-m-Y') }}</td>
                <td>Rp {{ number_format($r->total_harga, 0, ',', '.') }}</td>
                <td>
            <div class="d-flex justify-content-center gap-4">
                <a href="{{ route('reservasi.edit', $r->id_reservasi) }}" class="btn btn-warning btn-sm">Update</a>
                <form action="{{ route('reservasi.destroy', $r->id_reservasi) }}" method="POST" onsubmit="return confirm('Yakin ingin hapus?')">
                 @csrf @method('DELETE')
                <button class="btn btn-danger btn-sm">Hapus</button>
            </form>
        </div>
    </td>
</tr>

            @empty
            <tr><td colspan="7">Belum ada data.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $reservasis->links() }}
</div>
@endsection
