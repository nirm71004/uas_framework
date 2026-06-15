@extends('layouts.app')

@section('title', 'Detail Pengembalian')

@section('content')
<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <h6 class="text-muted">Informasi Rental</h6>
                <table class="table table-borderless">
                    <tr><th width="40%">Pelanggan</th><td>{{ $pengembalian->rental->pelanggan->nama }}</td></tr>
                    <tr><th>Mobil</th><td>{{ $pengembalian->rental->mobil->merk }} {{ $pengembalian->rental->mobil->model }}</td></tr>
                    <tr><th>Tanggal Sewa</th><td>{{ \Carbon\Carbon::parse($pengembalian->rental->tanggal_sewa)->format('d/m/Y') }}</td></tr>
                    <tr><th>Rencana Kembali</th><td>{{ \Carbon\Carbon::parse($pengembalian->rental->tanggal_kembali_rencana)->format('d/m/Y') }}</td></tr>
                    <tr><th>Biaya Sewa</th><td>Rp {{ number_format($pengembalian->rental->total_biaya, 0, ',', '.') }}</td></tr>
                </table>
            </div>
            <div class="col-md-6">
                <h6 class="text-muted">Informasi Pengembalian</h6>
                <table class="table table-borderless">
                    <tr><th width="40%">Tgl Kembali Aktual</th><td>{{ \Carbon\Carbon::parse($pengembalian->tanggal_kembali_aktual)->format('d/m/Y') }}</td></tr>
                    <tr><th>Kondisi Mobil</th><td>{{ ucfirst($pengembalian->kondisi_mobil) }}</td></tr>
                    <tr><th>Denda</th><td class="text-danger">Rp {{ number_format($pengembalian->denda, 0, ',', '.') }}</td></tr>
                    <tr><th>Total Pembayaran</th><td><strong style="color: #e91e63; font-size: 1.2rem;">Rp {{ number_format($pengembalian->total_pembayaran, 0, ',', '.') }}</strong></td></tr>
                    <tr><th>Catatan</th><td>{{ $pengembalian->catatan ?? '-' }}</td></tr>
                </table>
            </div>
        </div>
        <a href="{{ route('pengembalian.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>
</div>
@endsection
