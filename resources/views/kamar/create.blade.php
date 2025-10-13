@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Tambah Kamar</h3>
    <form action="{{ route('kamar.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Nama Kamar</label>
            <input type="text" name="Nama_kamar" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Status Kamar</label>
            <select name="Status_kamar" class="form-control" required>
                <option value="Available">Available</option>
                <option value="Unavailable">Unavailable</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Harga</label>
            <input type="text" name="Harga" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Kapasitas</label>
            <input type="text" name="kapasitas" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('kamar.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
