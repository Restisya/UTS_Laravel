<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        // ambil input pencarian dari form
        $search = $request->input('search');

        // jika ada keyword pencarian
        if ($search) {
            $Customers = Customer::where('nama', 'like', '%' . $search . '%')
                ->orWhere('no_hp', 'like', '%' . $search . '%')
                ->orWhere('email', 'like', '%' . $search . '%')
                ->paginate(5);
        } else {
            // jika tidak ada pencarian, tampilkan semua dengan pagination
            $Customers = Customer::paginate(5);
        }

        // kirim data ke view
        return view('customer.index', compact('Customers'));
    }

    public function create()
    {
        return view('customer.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'no_hp' => 'required',
            'email' => 'required|email'
        ]);

        Customer::create($request->all());
        return redirect()->route('customer.index')->with('success', 'Data customer berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $customer = Customer::findOrFail($id);
        return view('customer.edit', compact('customer'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'no_hp' => 'required',
            'email' => 'required|email'
        ]);

        $customer = Customer::findOrFail($id);
        $customer->update($request->all());

        return redirect()->route('customer.index')->with('success', 'Data customer berhasil diperbarui.');
    }


    public function destroy($id)
{
    $customer = Customer::findOrFail($id);

    // Cek apakah customer punya reservasi
    if ($customer->reservasi()->count() > 0) {
        // Kalau ada, redirect dengan alert error
        return redirect()->route('customer.index')
                         ->with('error', 'Customer ini tidak bisa dihapus karena masih memiliki reservasi aktif.');
    }

    // Kalau tidak ada, hapus customer
    $customer->delete();

    return redirect()->route('customer.index')
                     ->with('success', 'Customer berhasil dihapus.');
}
}
