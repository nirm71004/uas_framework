@extends('layouts.app')

@section('title', 'Data Rental')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="text-muted mb-0">Daftar Semua Rental</h5>
    <a href="{{ route('rental.create') }}" class="btn btn-pink">
        <i class="fas fa-plus"></i> Buat Rental Baru
    </a>
</div>

<div class="card">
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
                        <th>Total Biaya</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rentals as $index => $rental)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $rental->pelanggan->nama }}</td>
                        <td>{{ $rental->mobil->merk }} {{ $rental->mobil->model }} ({{ $rental->mobil->no_plat }})</td>
                        <td>{{ \Carbon\Carbon::parse($rental->tanggal_sewa)->format('d/m/Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($rental->tanggal_kembali_rencana)->format('d/m/Y') }}</td>
                        <td>Rp {{ number_format($rental->total_biaya, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge badge-{{ $rental->status }}">{{ ucfirst($rental->status) }}</span>
                        </td>
                        <td>
                            <a href="{{ route('rental.show', $rental) }}" class="btn btn-sm btn-info text-white">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('rental.edit', $rental) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('rental.destroy', $rental) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted">Belum ada data rental</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
