@extends('layouts.app')

@section('title', 'Data Pengembalian')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="text-muted mb-0">Daftar Semua Pengembalian</h5>
    <a href="{{ route('pengembalian.create') }}" class="btn btn-pink">
        <i class="fas fa-plus"></i> Proses Pengembalian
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
                        <th>Tgl Kembali</th>
                        <th>Kondisi</th>
                        <th>Denda</th>
                        <th>Total Bayar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengembalians as $index => $p)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $p->rental->pelanggan->nama }}</td>
                        <td>{{ $p->rental->mobil->merk }} {{ $p->rental->mobil->model }}</td>
                        <td>{{ \Carbon\Carbon::parse($p->tanggal_kembali_aktual)->format('d/m/Y') }}</td>
                        <td>
                            @if($p->kondisi_mobil == 'baik')
                                <span class="badge bg-success">Baik</span>
                            @elseif($p->kondisi_mobil == 'lecet')
                                <span class="badge bg-warning">Lecet</span>
                            @else
                                <span class="badge bg-danger">Rusak</span>
                            @endif
                        </td>
                        <td>Rp {{ number_format($p->denda, 0, ',', '.') }}</td>
                        <td><strong>Rp {{ number_format($p->total_pembayaran, 0, ',', '.') }}</strong></td>
                        <td>
                            <a href="{{ route('pengembalian.show', $p) }}" class="btn btn-sm btn-info text-white">
                                <i class="fas fa-eye"></i>
                            </a>
                            <form action="{{ route('pengembalian.destroy', $p) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted">Belum ada data pengembalian</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
