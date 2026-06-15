@extends('layouts.app')

@section('title', 'Edit Rental')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('rental.update', $rental) }}" method="POST">
            @csrf @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Pelanggan</label>
                    <input type="text" class="form-control" value="{{ $rental->pelanggan->nama }}" disabled>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Mobil</label>
                    <input type="text" class="form-control" value="{{ $rental->mobil->merk }} {{ $rental->mobil->model }}" disabled>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Kembali (Rencana)</label>
                    <input type="date" name="tanggal_kembali_rencana" class="form-control" value="{{ $rental->tanggal_kembali_rencana }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="aktif" {{ $rental->status == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="selesai" {{ $rental->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="batal" {{ $rental->status == 'batal' ? 'selected' : '' }}>Batal</option>
                    </select>
                </div>
                <div class="col-md-12 mb-3">
                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan" class="form-control" rows="2">{{ $rental->keterangan }}</textarea>
                </div>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-pink"><i class="fas fa-save"></i> Update</button>
                <a href="{{ route('rental.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
