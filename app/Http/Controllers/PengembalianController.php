<?php

namespace App\Http\Controllers;

use App\Models\Pengembalian;
use App\Models\Rental;
use Illuminate\Http\Request;

class PengembalianController extends Controller
{
    public function index()
    {
        $pengembalians = Pengembalian::with(['rental.mobil', 'rental.pelanggan'])->latest()->get();
        return view('pengembalian.index', compact('pengembalians'));
    }

    public function create()
    {
        $rentals = Rental::where('status', 'aktif')
            ->doesntHave('pengembalian')
            ->with(['mobil', 'pelanggan'])->get();
        return view('pengembalian.create', compact('rentals'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'rental_id' => 'required|exists:rentals,id',
            'tanggal_kembali_aktual' => 'required|date',
            'kondisi_mobil' => 'required',
        ]);

        $rental = Rental::find($request->rental_id);
        $tanggalRencana = \Carbon\Carbon::parse($rental->tanggal_kembali_rencana);
        $tanggalAktual = \Carbon\Carbon::parse($request->tanggal_kembali_aktual);

        $denda = 0;
        if ($tanggalAktual->gt($tanggalRencana)) {
            $hariTerlambat = $tanggalRencana->diffInDays($tanggalAktual);
            $denda = $hariTerlambat * ($rental->mobil->harga_sewa_per_hari * 1.5);
        }

        if ($request->kondisi_mobil == 'lecet') {
            $denda += 200000;
        } elseif ($request->kondisi_mobil == 'rusak') {
            $denda += 500000;
        }

        $totalPembayaran = $rental->total_biaya + $denda;

        Pengembalian::create([
            'rental_id' => $request->rental_id,
            'tanggal_kembali_aktual' => $request->tanggal_kembali_aktual,
            'kondisi_mobil' => $request->kondisi_mobil,
            'denda' => $denda,
            'total_pembayaran' => $totalPembayaran,
            'catatan' => $request->catatan,
        ]);

        $rental->update(['status' => 'selesai']);
        $rental->mobil->update(['status' => 'tersedia']);

        return redirect()->route('pengembalian.index')->with('success', 'Pengembalian berhasil dicatat!');
    }

    public function show(Pengembalian $pengembalian)
    {
        $pengembalian->load(['rental.mobil', 'rental.pelanggan']);
        return view('pengembalian.show', compact('pengembalian'));
    }

    public function destroy(Pengembalian $pengembalian)
    {
        $pengembalian->rental->update(['status' => 'aktif']);
        $pengembalian->rental->mobil->update(['status' => 'disewa']);
        $pengembalian->delete();
        return redirect()->route('pengembalian.index')->with('success', 'Data pengembalian berhasil dihapus!');
    }
}
