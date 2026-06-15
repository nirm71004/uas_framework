@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card stat-card p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted mb-1">Total Mobil</h6>
                    <h3 class="mb-0" style="color: #e91e63;">{{ $totalMobil }}</h3>
                    <small class="text-success">{{ $mobilTersedia }} tersedia</small>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-car"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card stat-card p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted mb-1">Total Pelanggan</h6>
                    <h3 class="mb-0" style="color: #e91e63;">{{ $totalPelanggan }}</h3>
                    <small class="text-muted">pelanggan terdaftar</small>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card stat-card p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted mb-1">Total Rental</h6>
                    <h3 class="mb-0" style="color: #e91e63;">{{ $totalRental }}</h3>
                    <small class="text-info">{{ $rentalAktif }} aktif</small>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-file-contract"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card stat-card p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted mb-1">Pengembalian</h6>
                    <h3 class="mb-0" style="color: #e91e63;">{{ $totalPengembalian }}</h3>
                    <small class="text-muted">total kembali</small>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-undo-alt"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Rental Terbaru -->
<div class="card">
    <div class="card-header bg-white">
        <h5 class="mb-0" style="color: #e91e63;"><i class="fas fa-clock"></i> Rental Terbaru</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Pelanggan</th>
                        <th>Mobil</th>
                        <th>Tgl Sewa</th>
                        <th>Tgl Kembali</th>
                        <th>Status</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rentalTerbaru as $index => $rental)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $rental->pelanggan->nama }}</td>
                        <td>{{ $rental->mobil->merk }} {{ $rental->mobil->model }}</td>
                        <td>{{ \Carbon\Carbon::parse($rental->tanggal_sewa)->format('d/m/Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($rental->tanggal_kembali_rencana)->format('d/m/Y') }}</td>
                        <td>
                            <span class="badge badge-{{ $rental->status }}">{{ ucfirst($rental->status) }}</span>
                        </td>
                        <td>Rp {{ number_format($rental->total_biaya, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">Belum ada data rental</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
