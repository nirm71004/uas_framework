<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
use App\Models\Pelanggan;
use App\Models\Rental;
use App\Models\Pengembalian;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMobil = Mobil::count();
        $totalPelanggan = Pelanggan::count();
        $totalRental = Rental::count();
        $totalPengembalian = Pengembalian::count();
        $mobilTersedia = Mobil::where('status', 'tersedia')->count();
        $rentalAktif = Rental::where('status', 'aktif')->count();

        $rentalTerbaru = Rental::with(['mobil', 'pelanggan'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalMobil',
            'totalPelanggan',
            'totalRental',
            'totalPengembalian',
            'mobilTersedia',
            'rentalAktif',
            'rentalTerbaru'
        ));
    }
}