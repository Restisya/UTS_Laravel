@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>Edit Customer</h3>

    <form action="{{ route('customer.update', $customer->id_customer) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Nama Customer</label>
            <input type="text" name="nama" value="{{ $customer->nama }}" class="form-control" required>
        </div>

        <div class="form-group mt-2">
            <label>No HP</label>
            <input type="text" name="no_hp" value="{{ $customer->no_hp }}" class="form-control" required>
        </div>

        <div class="form-group mt-2">
            <label>Email</label>
            <input type="email" name="email" value="{{ $customer->email }}" class="form-control" required>
        </div>

        <div class="mt-3">
            <button type="submit" class="btn btn-warning">Update</button>
            <a href="{{ route('customer.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>
@endsection
