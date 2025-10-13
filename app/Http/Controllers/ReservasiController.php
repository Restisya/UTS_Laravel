<?php
namespace App\Http\Controllers;

use App\Models\Reservasi;
use App\Models\Kamar;
use App\Models\Customer;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReservasiController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->get('q');

        $reservasis = Reservasi::with(['customer','kamar'])
            ->when($q, function($query) use ($q){
                $query->whereHas('customer', fn($q2) => $q2->where('nama','like',"%{$q}%"))
                      ->orWhereHas('kamar', fn($q3) => $q3->where('Nama_kamar','like',"%{$q}%"));
            })
            ->orderBy('id_reservasi','desc')
            ->paginate(5)
            ->withQueryString();

        return view('reservasi.index', compact('reservasis','q'));
    }

   public function create()
{
    $customers = Customer::orderBy('nama')->get();
    $kamars = Kamar::where('Status_kamar', 'available')
    ->select('id_kamar', 'Nama_kamar', 'Harga')  
    ->orderBy('Nama_kamar')
    ->get();

    return view('reservasi.create', compact('customers','kamars'));
}


    public function store(Request $request)
    {
        $data = $request->validate([
            'id_customer' => 'required|exists:customer,id_customer',
            'id_kamar' => 'required|exists:kamar,id_kamar',
            'tanggal_checkin' => 'required|date',
            'tanggal_checkout' => 'required|date|after:tanggal_checkin',
        ]);

        // ambil harga kamar dari DB (secure)
        $kamar = Kamar::findOrFail($data['id_kamar']);
        $in = Carbon::parse($data['tanggal_checkin']);
        $out = Carbon::parse($data['tanggal_checkout']);
        $days = $in->diffInDays($out);
        if ($days < 1) $days = 1; // safety
        $total = $days * $kamar->Harga;

        $data['total_harga'] = $total;

        Reservasi::create($data);

        return redirect()->route('reservasi.index')->with('success','Reservasi berhasil dibuat.');
    }

    public function show(Reservasi $reservasi)
    {
        return redirect()->route('reservasi.index');
    }

    public function edit(Reservasi $reservasi)
    {

    // Ambil kamar yang available, plus kamar yang sedang dipilih reservasi ini
    $kamar = Kamar::where('Status_kamar', 'available')
        ->orWhere('id_kamar', $reservasi->id_kamar)
        ->get();

    $customer = Customer::all();

    return view('reservasi.edit', compact('reservasi', 'kamar', 'customer'));
    }

    public function update(Request $request, Reservasi $reservasi)
    {
        $data = $request->validate([
            'id_customer' => 'required|exists:customer,id_customer',
            'id_kamar' => 'required|exists:kamar,id_kamar',
            'tanggal_checkin' => 'required|date',
            'tanggal_checkout' => 'required|date|after:tanggal_checkin',
        ]);

        $kamar = Kamar::findOrFail($data['id_kamar']);
        $in = Carbon::parse($data['tanggal_checkin']);
        $out = Carbon::parse($data['tanggal_checkout']);
        $days = $in->diffInDays($out);
        if ($days < 1) $days = 1;
        $total = $days * $kamar->Harga;
        $data['total_harga'] = $total;

        $reservasi->update($data);

        return redirect()->route('reservasi.index')->with('success','Reservasi berhasil diupdate.');
    }

    public function destroy(Reservasi $reservasi)
    {
        $reservasi->delete();
        return redirect()->route('reservasi.index')->with('success','Reservasi berhasil dihapus.');
    }

    // Endpoint ajax untuk harga kamar
    public function getKamarHarga(Kamar $kamar)
    {
        return response()->json(['Harga' => $kamar->Harga]);
    }
}
