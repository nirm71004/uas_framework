@extends('layouts.app')

@section('title', 'Detail Rental')

@section('content')
<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <h6 class="text-muted">Informasi Rental</h6>
                <table class="table table-borderless">
                    <tr><th width="40%">Pelanggan</th><td>{{ $rental->pelanggan->nama }}</td></tr>
                    <tr><th>Mobil</th><td>{{ $rental->mobil->merk }} {{ $rental->mobil->model }} ({{ $rental->mobil->no_plat }})</td></tr>
                    <tr><th>Tanggal Sewa</th><td>{{ \Carbon\Carbon::parse($rental->tanggal_sewa)->format('d/m/Y') }}</td></tr>
                    <tr><th>Tanggal Kembali</th><td>{{ \Carbon\Carbon::parse($rental->tanggal_kembali_rencana)->format('d/m/Y') }}</td></tr>
                    <tr><th>Total Biaya</th><td><strong>Rp {{ number_format($rental->total_biaya, 0, ',', '.') }}</strong></td></tr>
                    <tr><th>Status</th><td><span class="badge badge-{{ $rental->status }}">{{ ucfirst($rental->status) }}</span></td></tr>
                    <tr><th>Keterangan</th><td>{{ $rental->keterangan ?? '-' }}</td></tr>
                </table>
            </div>
            <div class="col-md-6">
                <h6 class="text-muted">Informasi Pengembalian</h6>
                @if($rental->pengembalian)
                <table class="table table-borderless">
                    <tr><th width="40%">Tgl Kembali Aktual</th><td>{{ \Carbon\Carbon::parse($rental->pengembalian->tanggal_kembali_aktual)->format('d/m/Y') }}</td></tr>
                    <tr><th>Kondisi Mobil</th><td>{{ ucfirst($rental->pengembalian->kondisi_mobil) }}</td></tr>
                    <tr><th>Denda</th><td>Rp {{ number_format($rental->pengembalian->denda, 0, ',', '.') }}</td></tr>
                    <tr><th>Total Pembayaran</th><td><strong>Rp {{ number_format($rental->pengembalian->total_pembayaran, 0, ',', '.') }}</strong></td></tr>
                    <tr><th>Catatan</th><td>{{ $rental->pengembalian->catatan ?? '-' }}</td></tr>
                </table>
                @else
                <p class="text-muted">Belum ada data pengembalian</p>
                @endif
            </div>
        </div>
        <a href="{{ route('rental.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>
</div>
@endsection
