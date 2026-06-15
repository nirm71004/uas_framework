@extends('layouts.app')

@section('title', 'Proses Pengembalian')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('pengembalian.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Pilih Rental Aktif</label>
                    <select name="rental_id" class="form-select @error('rental_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Rental --</option>
                        @foreach($rentals as $rental)
                            <option value="{{ $rental->id }}">{{ $rental->pelanggan->nama }} - {{ $rental->mobil->merk }} {{ $rental->mobil->model }} ({{ $rental->mobil->no_plat }})</option>
                        @endforeach
                    </select>
                    @error('rental_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Kembali Aktual</label>
                    <input type="date" name="tanggal_kembali_aktual" class="form-control @error('tanggal_kembali_aktual') is-invalid @enderror" value="{{ old('tanggal_kembali_aktual', date('Y-m-d')) }}" required>
                    @error('tanggal_kembali_aktual')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Kondisi Mobil</label>
                    <select name="kondisi_mobil" class="form-select" required>
                        <option value="baik">Baik</option>
                        <option value="lecet">Lecet (+Rp 200.000)</option>
                        <option value="rusak">Rusak (+Rp 500.000)</option>
                    </select>
                </div>
                <div class="col-md-12 mb-3">
                    <label class="form-label">Catatan (opsional)</label>
                    <textarea name="catatan" class="form-control" rows="2">{{ old('catatan') }}</textarea>
                </div>
            </div>
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> <strong>Info:</strong> Denda keterlambatan = 1.5x harga sewa/hari × jumlah hari terlambat. Denda kondisi mobil ditambahkan otomatis.
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-pink"><i class="fas fa-save"></i> Proses Pengembalian</button>
                <a href="{{ route('pengembalian.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
