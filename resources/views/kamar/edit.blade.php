@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Update Kamar</h3>
    <form action="{{ route('kamar.update', ['kamar' => $kamar->id_kamar]) }}" method="POST">
    @csrf
    @method('PUT')
        <div class="mb-3">
            <label>Nama Kamar</label>
            <input type="text" name="Nama_kamar" class="form-control" value="{{ $kamar->nama_kamar }}" required>
        </div>
        <div class="mb-3">
            <label>Status Kamar</label>
            <select name="Status_kamar" class="form-control" required>
                <option value="Available" {{ $kamar->status_kamar == 'Available' ? 'selected' : '' }}>Available</option>
                <option value="Unavailable" {{ $kamar->status_kamar == 'Unavailable' ? 'selected' : '' }}>Unavailable</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Harga</label>
            <input type="text" name="Harga" class="form-control" value="{{ $kamar->Harga }}" required>
        </div>
        <div class="mb-3">
            <label>Kapasitas</label>
            <input type="text" name="kapasitas" class="form-control" value="{{ $kamar->kapasitas }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('kamar.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
