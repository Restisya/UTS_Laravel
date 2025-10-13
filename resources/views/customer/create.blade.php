@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>Tambah Customer</h3>

    <form action="{{ route('customer.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Nama Customer</label>
            <input type="text" name="nama" class="form-control" required>
        </div>

        <div class="form-group mt-2">
            <label>No HP</label>
            <input type="text" name="no_hp" class="form-control" required>
        </div>

        <div class="form-group mt-2">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mt-3">
            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="{{ route('customer.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>
@endsection
