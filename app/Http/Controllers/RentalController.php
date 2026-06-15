<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use App\Models\Mobil;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

class RentalController extends Controller
{
    public function index()
    {
        $rentals = Rental::with(['mobil', 'pelanggan'])->latest()->get();
        return view('rental.index', compact('rentals'));
    }

    public function create()
    {
        $mobils = Mobil::where('status', 'tersedia')->get();
        $pelanggans = Pelanggan::all();
        return view('rental.create', compact('mobils', 'pelanggans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'mobil_id' => 'required|exists:mobils,id',
            'pelanggan_id' => 'required|exists:pelanggans,id',
            'tanggal_sewa' => 'required|date',
            'tanggal_kembali_rencana' => 'required|date|after:tanggal_sewa',
        ]);

        $mobil = Mobil::find($request->mobil_id);
        $tanggalSewa = \Carbon\Carbon::parse($request->tanggal_sewa);
        $tanggalKembali = \Carbon\Carbon::parse($request->tanggal_kembali_rencana);
        $jumlahHari = $tanggalSewa->diffInDays($tanggalKembali);
        $totalBiaya = $jumlahHari * $mobil->harga_sewa_per_hari;

        Rental::create([
            'mobil_id' => $request->mobil_id,
            'pelanggan_id' => $request->pelanggan_id,
            'tanggal_sewa' => $request->tanggal_sewa,
            'tanggal_kembali_rencana' => $request->tanggal_kembali_rencana,
            'total_biaya' => $totalBiaya,
            'status' => 'aktif',
            'keterangan' => $request->keterangan,
        ]);

        $mobil->update(['status' => 'disewa']);

        return redirect()->route('rental.index')->with('success', 'Rental berhasil dibuat!');
    }

    public function show(Rental $rental)
    {
        $rental->load(['mobil', 'pelanggan', 'pengembalian']);
        return view('rental.show', compact('rental'));
    }

    public function edit(Rental $rental)
    {
        $mobils = Mobil::all();
        $pelanggans = Pelanggan::all();
        return view('rental.edit', compact('rental', 'mobils', 'pelanggans'));
    }

    public function update(Request $request, Rental $rental)
    {
        $request->validate([
            'tanggal_kembali_rencana' => 'required|date',
            'status' => 'required',
        ]);

        $rental->update($request->only(['tanggal_kembali_rencana', 'status', 'keterangan']));

        if ($request->status == 'batal') {
            $rental->mobil->update(['status' => 'tersedia']);
        }

        return redirect()->route('rental.index')->with('success', 'Data rental berhasil diupdate!');
    }

    public function destroy(Rental $rental)
    {
        $rental->mobil->update(['status' => 'tersedia']);
        $rental->delete();
        return redirect()->route('rental.index')->with('success', 'Data rental berhasil dihapus!');
    }
}
