@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white fw-bold d-flex justify-content-between align-items-center">
        <span>Detail Kamar Hotel</span>
        <span class="badge bg-secondary">{{ $kamar->id_kamar }}</span>
    </div>
    <div class="card-body">
        <div class="row g-4 align-items-start">
            <div class="col-md-4">
                @if($kamar->gambar && file_exists(public_path('storage/' . $kamar->gambar)))
                    <img src="{{ asset('storage/' . $kamar->gambar) }}" alt="{{ $kamar->tipe_kamar }}" class="img-fluid rounded shadow-sm border w-100" style="max-height: 280px; object-fit: cover;">
                @else
                    <div class="bg-light border rounded d-flex align-items-center justify-content-center text-muted" style="height: 220px;">
                        <span>Gambar tidak tersedia</span>
                    </div>
                @endif
            </div>
            <div class="col-md-8">
                <table class="table table-bordered mb-0">
                    <tr>
                        <th width="200">ID Kamar</th>
                        <td>{{ $kamar->id_kamar }}</td>
                    </tr>
                    <tr>
                        <th>Tipe Kamar</th>
                        <td>{{ $kamar->tipe_kamar }}</td>
                    </tr>
                    <tr>
                        <th>Harga per Malam</th>
                        <td>Rp {{ number_format($kamar->harga_per_malam, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <th>Kapasitas Orang</th>
                        <td>{{ $kamar->kapasitas_orang }} Orang</td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            @if($kamar->status == 'Tersedia')
                                <span class="badge bg-success">Tersedia</span>
                            @elseif($kamar->status == 'Terisi')
                                <span class="badge bg-danger">Terisi</span>
                            @else
                                <span class="badge bg-warning text-dark">Maintenance</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Fasilitas</th>
                        <td>{{ $kamar->fasilitas }}</td>
                    </tr>
                </table>

                <div class="mt-3 d-flex gap-2">
                    <a href="{{ route('kamar.edit', $kamar->id_kamar) }}" class="btn btn-success btn-sm">Edit Data</a>
                    <a href="{{ route('kamar.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection