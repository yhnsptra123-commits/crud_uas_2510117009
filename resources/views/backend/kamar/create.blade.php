@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">Tambah Data Kamar Hotel</h5>
            <a href="{{ route('kamar.index') }}" class="btn btn-secondary btn-sm">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>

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
                    <label for="id_kamar" class="form-label">ID Kamar <span class="text-danger">*</span></label>
                    <input type="text" name="id_kamar" id="id_kamar" class="form-control @error('id_kamar') is-invalid @enderror"
                           value="{{ old('id_kamar') }}" placeholder="Contoh: kmr-002" required>
                    @error('id_kamar')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="tipe_kamar" class="form-label">Tipe Kamar <span class="text-danger">*</span></label>
                    <input type="text" name="tipe_kamar" id="tipe_kamar" class="form-control @error('tipe_kamar') is-invalid @enderror"
                           value="{{ old('tipe_kamar') }}" placeholder="Contoh: Deluxe, Suite" required>
                    @error('tipe_kamar')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="harga_per_malam" class="form-label">Harga / Malam <span class="text-danger">*</span></label>
                    <input type="number" name="harga_per_malam" id="harga_per_malam" class="form-control @error('harga_per_malam') is-invalid @enderror"
                           value="{{ old('harga_per_malam') }}" min="10000" step="1" placeholder="Contoh: 1500000" required>
                    @error('harga_per_malam')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="kapasitas_orang" class="form-label">Kapasitas (Orang) <span class="text-danger">*</span></label>
                    <input type="number" name="kapasitas_orang" id="kapasitas_orang" class="form-control @error('kapasitas_orang') is-invalid @enderror"
                           value="{{ old('kapasitas_orang') }}" min="1" max="20" placeholder="Contoh: 2" required>
                    @error('kapasitas_orang')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                    <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                        <option value="">-- Pilih Status --</option>
                        <option value="Tersedia" {{ old('status') == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                        <option value="Terisi" {{ old('status') == 'Terisi' ? 'selected' : '' }}>Terisi</option>
                        <option value="Maintenance" {{ old('status') == 'Maintenance' ? 'selected' : '' }}>Maintenance</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="gambar" class="form-label">Gambar Kamar <span class="text-danger">*</span></label>
                    <input type="file" name="gambar" id="gambar" accept="image/jpeg,image/png,image/jpg,image/webp"
                           class="form-control @error('gambar') is-invalid @enderror" required>
                    <small class="text-muted">Format: JPG, JPEG, PNG, WEBP. Maksimal 2 MB.</small>
                    @error('gambar')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label for="fasilitas" class="form-label">Fasilitas <span class="text-danger">*</span></label>
                    <textarea name="fasilitas" id="fasilitas" rows="3" class="form-control @error('fasilitas') is-invalid @enderror"
                              placeholder="Contoh: AC, Wi-Fi, TV LED, Bathub" required>{{ old('fasilitas') }}</textarea>
                    @error('fasilitas')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan Data
                </button>
                <a href="{{ route('kamar.index') }}" class="btn btn-light border">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection