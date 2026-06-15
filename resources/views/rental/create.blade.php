@extends('layouts.app')

@section('title', 'Buat Rental Baru')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('rental.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Pelanggan</label>
                    <select name="pelanggan_id" class="form-select @error('pelanggan_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Pelanggan --</option>
                        @foreach($pelanggans as $pelanggan)
                            <option value="{{ $pelanggan->id }}">{{ $pelanggan->nama }} ({{ $pelanggan->nik }})</option>
                        @endforeach
                    </select>
                    @error('pelanggan_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Mobil</label>
                    <select name="mobil_id" class="form-select @error('mobil_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Mobil --</option>
                        @foreach($mobils as $mobil)
                            <option value="{{ $mobil->id }}">{{ $mobil->merk }} {{ $mobil->model }} ({{ $mobil->no_plat }}) - Rp {{ number_format($mobil->harga_sewa_per_hari, 0, ',', '.') }}/hari</option>
                        @endforeach
                    </select>
                    @error('mobil_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Sewa</label>
                    <input type="date" name="tanggal_sewa" class="form-control @error('tanggal_sewa') is-invalid @enderror" value="{{ old('tanggal_sewa') }}" required>
                    @error('tanggal_sewa')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Kembali (Rencana)</label>
                    <input type="date" name="tanggal_kembali_rencana" class="form-control @error('tanggal_kembali_rencana') is-invalid @enderror" value="{{ old('tanggal_kembali_rencana') }}" required>
                    @error('tanggal_kembali_rencana')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-12 mb-3">
                    <label class="form-label">Keterangan (opsional)</label>
                    <textarea name="keterangan" class="form-control" rows="2">{{ old('keterangan') }}</textarea>
                </div>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-pink"><i class="fas fa-save"></i> Simpan Rental</button>
                <a href="{{ route('rental.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
