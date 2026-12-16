@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white fw-bold">Tambah Data Kamar Hotel</div>
    <div class="card-body">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('kamar.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">ID Kamar <span class="text-danger">*</span></label>
                    <input type="text" name="id_kamar" class="form-control @error('id_kamar') is-invalid @enderror" value="{{ old('id_kamar') }}" placeholder="Contoh: KMR-001">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tipe Kamar <span class="text-danger">*</span></label>
                    <input type="text" name="tipe_kamar" class="form-control @error('tipe_kamar') is-invalid @enderror" value="{{ old('tipe_kamar') }}" placeholder="Contoh: Deluxe Room / Suite">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Harga per Malam (Rp) <span class="text-danger">*</span></label>
                    <input type="number" name="harga_per_malam" class="form-control @error('harga_per_malam') is-invalid @enderror" value="{{ old('harga_per_malam') }}" placeholder="Contoh: 500000">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Kapasitas Orang <span class="text-danger">*</span></label>
                    <input type="number" name="kapasitas_orang" class="form-control @error('kapasitas_orang') is-invalid @enderror" value="{{ old('kapasitas_orang') }}" placeholder="Contoh: 2">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Status <span class="text-danger">*</span></label>
                    <select name="status" class="form-select @error('status') is-invalid @enderror">
                        <option value="Tersedia" {{ old('status', 'Tersedia') == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                        <option value="Terisi" {{ old('status') == 'Terisi' ? 'selected' : '' }}>Terisi</option>
                        <option value="Maintenance" {{ old('status') == 'Maintenance' ? 'selected' : '' }}>Maintenance</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Gambar Kamar <span class="text-danger">*</span></label>
                    <input type="file" name="gambar" class="form-control @error('gambar') is-invalid @enderror" accept="image/*">
                </div>
                <div class="col-12">
                    <label class="form-label">Fasilitas <span class="text-danger">*</span></label>
                    <textarea name="fasilitas" rows="3" class="form-control @error('fasilitas') is-invalid @enderror" placeholder="Contoh: AC, WiFi Gratis, Smart TV, Water Heater, Sarapan">{{ old('fasilitas') }}</textarea>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan Data</button>
                <a href="{{ route('kamar.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection