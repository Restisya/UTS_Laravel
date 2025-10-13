@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Halaman Kamar</h2>
    
    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- Tombol tambah --}}
        <a href="{{ route('kamar.create') }}" class="btn btn-primary mb-3">+ Tambah Kamar</a>
        <form action="{{ route('kamar.index') }}" method="GET" class="mb-3 d-flex" style="gap:10px;">
            <input type="text" name="search" class="form-control" placeholder="Cari kamar..." value="{{ $search }}">
            <button class="btn btn-success ">Cari</button>
        </form>

     <table class="table table-ordered table-striped">
        <thead >
            <tr>
                <th>Nama Kamar</th>
                <th>Status Kamar</th>
                <th>Harga</th>
                <th>Kapasitas</th>
                <th width="150px">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($kamars as $kamar)
                <tr>
                    <td>{{ $kamar->Nama_kamar }}</td>
                    <td>
                        @if ($kamar->Status_kamar == 'Available')
                            <span class="badge bg-success">Available</span>
                        @else
                            <span class="badge bg-danger">Unavailable</span>
                        @endif
                    </td>
                    <td>Rp {{ number_format($kamar->Harga, 0, ',', '.') }}</td>
                    <td>{{ $kamar->kapasitas }}</td>
                    <td>
                        <a href="{{ route('kamar.edit', ['kamar' => $kamar->id_kamar]) }}" class="btn btn-warning btn-sm">Update</a>
                        <form action="{{ route('kamar.destroy', ['kamar' => $kamar->id_kamar]) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                         <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $kamars->links() }}
</div>
@endsection
