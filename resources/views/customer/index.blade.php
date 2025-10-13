@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>Daftar Customer</h3>

    {{-- Tombol tambah --}}
    <a href="{{ route('customer.create') }}" class="btn btn-primary mb-3">+ Tambah Customer</a>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- Form pencarian --}}
    <form action="{{ route('customer.index') }}" method="GET" class="mb-3 d-flex" style="gap:10px;">
        <input type="text" name="search" class="form-control" placeholder="Cari customer..." value="{{ request('search') }}">
        <button class="btn btn-success">Cari</button>
    </form>

    {{-- Tabel data customer --}}
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Nama</th>
                <th>No HP</th>
                <th>Email</th>
                <th width="150px">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($Customers as $customer)
                <tr>
                    <td>{{ $customer->nama}}</td>
                    <td>{{ $customer->no_hp }}</td>
                    <td>{{ $customer->email }}</td>
                    <td>
                        <a href="{{ route('customer.edit', $customer->id_customer) }}" class="btn btn-warning btn-sm">Update</a>
                        <form action="{{ route('customer.destroy', $customer->id_customer) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Yakin mau hapus data ini?')" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center">Belum ada data customer.</td></tr>
            @endforelse
        </tbody>
    </table>
     {{ $Customers->links() }}
</div>
@endsection
