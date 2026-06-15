@extends('layouts.app')

@section('title', 'Data Mobil')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="text-muted mb-0">Daftar Semua Mobil</h5>
    <a href="{{ route('mobil.create') }}" class="btn btn-pink">
        <i class="fas fa-plus"></i> Tambah Mobil
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>No Plat</th>
                        <th>Merk</th>
                        <th>Model</th>
                        <th>Tahun</th>
                        <th>Warna</th>
                        <th>Harga/Hari</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mobils as $index => $mobil)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td><strong>{{ $mobil->no_plat }}</strong></td>
                        <td>{{ $mobil->merk }}</td>
                        <td>{{ $mobil->model }}</td>
                        <td>{{ $mobil->tahun }}</td>
                        <td>{{ $mobil->warna }}</td>
                        <td>Rp {{ number_format($mobil->harga_sewa_per_hari, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge badge-{{ $mobil->status }}">{{ ucfirst($mobil->status) }}</span>
                        </td>
                        <td>
                            <a href="{{ route('mobil.edit', $mobil) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('mobil.destroy', $mobil) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted">Belum ada data mobil</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
