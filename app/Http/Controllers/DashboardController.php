<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\Customer;
use App\Models\Reservasi;

class DashboardController extends Controller
{
    public function index()
    {
        // Ambil data total dari database
        $totalCustomer = Customer::count();
        $totalReservasi = Reservasi::count();

        // Kirim ke view dashboard
        return view('dashboard', compact( 'totalCustomer', 'totalReservasi'));
    }
}
