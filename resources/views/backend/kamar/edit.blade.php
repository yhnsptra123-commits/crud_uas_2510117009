@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white fw-bold">Edit Data Kamar Hotel ({{ $kamar->id_kamar }})</div>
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

        <form action="{{ route('kamar.update', $kamar->id_kamar) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">ID Kamar</label>
                    <input type="text" class="form-control bg-light" value="{{ $kamar->id_kamar }}" readonly>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tipe Kamar <span class="text-danger">*</span></label>
                    <input type="text" name="tipe_kamar" class="form-control" value="{{ old('tipe_kamar', $kamar->tipe_kamar) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Harga per Malam (Rp) <span class="text-danger">*</span></label>
                    <input type="number" name="harga_per_malam" class="form-control" value="{{ old('harga_per_malam', $kamar->harga_per_malam) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Kapasitas Orang <span class="text-danger">*</span></label>
                    <input type="number" name="kapasitas_orang" class="form-control" value="{{ old('kapasitas_orang', $kamar->kapasitas_orang) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Status <span class="text-danger">*</span></label>
                    <select name="status" class="form-select" required>
                        <option value="Tersedia" {{ old('status', $kamar->status) == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                        <option value="Terisi" {{ old('status', $kamar->status) == 'Terisi' ? 'selected' : '' }}>Terisi</option>
                        <option value="Maintenance" {{ old('status', $kamar->status) == 'Maintenance' ? 'selected' : '' }}>Maintenance</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Ganti Gambar Kamar (Opsional)</label>
                    <input type="file" name="gambar" class="form-control" accept="image/*">
                    @if($kamar->gambar)
                        <div class="mt-2">
                            <img src="{{ asset('storage/' . $kamar->gambar) }}" alt="{{ $kamar->tipe_kamar }}" width="120" height="80" class="rounded object-fit-cover border">
                        </div>
                    @endif
                </div>
                <div class="col-12">
                    <label class="form-label">Fasilitas <span class="text-danger">*</span></label>
                    <textarea name="fasilitas" rows="3" class="form-control" required>{{ old('fasilitas', $kamar->fasilitas) }}</textarea>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-success">Update Data</button>
                <a href="{{ route('kamar.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection