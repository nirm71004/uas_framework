@extends('layouts.app')

@section('title', 'Edit Mobil')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('mobil.update', $mobil) }}" method="POST">
            @csrf @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">No Plat</label>
                    <input type="text" name="no_plat" class="form-control @error('no_plat') is-invalid @enderror" value="{{ old('no_plat', $mobil->no_plat) }}" required>
                    @error('no_plat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Merk</label>
                    <input type="text" name="merk" class="form-control @error('merk') is-invalid @enderror" value="{{ old('merk', $mobil->merk) }}" required>
                    @error('merk')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Model</label>
                    <input type="text" name="model" class="form-control @error('model') is-invalid @enderror" value="{{ old('model', $mobil->model) }}" required>
                    @error('model')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tahun</label>
                    <input type="number" name="tahun" class="form-control @error('tahun') is-invalid @enderror" value="{{ old('tahun', $mobil->tahun) }}" required>
                    @error('tahun')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Warna</label>
                    <input type="text" name="warna" class="form-control @error('warna') is-invalid @enderror" value="{{ old('warna', $mobil->warna) }}" required>
                    @error('warna')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Harga Sewa/Hari (Rp)</label>
                    <input type="number" name="harga_sewa_per_hari" class="form-control @error('harga_sewa_per_hari') is-invalid @enderror" value="{{ old('harga_sewa_per_hari', $mobil->harga_sewa_per_hari) }}" required>
                    @error('harga_sewa_per_hari')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="tersedia" {{ $mobil->status == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                        <option value="disewa" {{ $mobil->status == 'disewa' ? 'selected' : '' }}>Disewa</option>
                        <option value="maintenance" {{ $mobil->status == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                    </select>
                </div>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-pink"><i class="fas fa-save"></i> Update</button>
                <a href="{{ route('mobil.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
