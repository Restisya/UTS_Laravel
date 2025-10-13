@extends('layouts.app')

@section('content')
<div class="container text-center">
    <h2 class="mb-5">Selamat Datang di Dashboard Mountview</h2>
    <link rel="stylesheet" href="{{ asset('assets/dashboard.css') }}">

    <div class="row justify-content-center">

        <!-- Card Customer -->
        <div class="col-md-4 mb-4">
            <a href="{{ url('/customer') }}" style="text-decoration:none; color:inherit;">
                <div class="card dashboard-card">
                    <div class="icon-container">
                        <img src="{{ asset('assets/img/icon.jpg') }}" alt="Customer Icon">
                    </div>
                    <h4>Jumlah Customer</h4>
                    <h2>{{ $totalCustomer }}</h2>
                </div>
            </a>
        </div>

        <!-- Card Reservasi -->
        <div class="col-md-4 mb-4">
            <a href="{{ url('/reservasi') }}" style="text-decoration:none; color:inherit;">
                <div class="card dashboard-card">
                    <div class="icon-container">
                        <img src="{{ asset('assets/img/resev.jpg') }}" alt="Reservasi Icon">
                    </div>
                    <h4>Jumlah Reservasi</h4>
                    <h2>{{ $totalReservasi }}</h2>
                </div>
            </a>
        </div>
    </div>
</div>
@endsection
