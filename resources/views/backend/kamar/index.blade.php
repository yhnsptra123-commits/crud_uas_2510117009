@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">Data Kamar Hotel</h5>
            <div class="d-flex gap-2">
                <a href="{{ route('kamar.create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-lg"></i> Add Data
                </a>
                <a href="{{ route('kamar.pdf') }}" class="btn btn-secondary btn-sm">
                    <i class="bi bi-file-earmark-pdf"></i> Export PDF
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table id="tableKamar" class="table table-bordered table-striped align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>ID Kamar</th>
                        <th>Gambar</th>
                        <th>Tipe Kamar</th>
                        <th>Harga / Malam</th>
                        <th>Fasilitas</th>
                        <th>Status</th>
                        <th>Kapasitas</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($kamars as $index =>$kamar)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="fw-bold">{{ $kamar->id_kamar }}</td>
                        <td>
                            @if($kamar->gambar && file_exists(public_path('storage/' .$kamar->gambar)))
                                <img src="{{ asset('storage/' . $kamar->gambar) }}" alt="{{ $kamar->tipe_kamar }}" width="75" height="55" class="rounded object-fit-cover border">
                            @else
                                <span class="badge bg-secondary">No Image</span>
                            @endif
                        </td>
                        <td>{{ $kamar->tipe_kamar }}</td>
                        <td>Rp {{ number_format($kamar->harga_per_malam, 0, ',', '.') }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($kamar->fasilitas, 45) }}</td>
                        <td>
                            @if($kamar->status == 'Tersedia')
                                <span class="badge bg-success">Tersedia</span>
                            @elseif($kamar->status == 'Terisi')
                                <span class="badge bg-danger">Terisi</span>
                            @else
                                <span class="badge bg-warning text-dark">Maintenance</span>
                            @endif
                        </td>
                        <td>{{ $kamar->kapasitas_orang }} Orang</td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('kamar.show', $kamar->id_kamar) }}" class="btn btn-info btn-sm text-white">Detail</a>
                                <a href="{{ route('kamar.edit', $kamar->id_kamar) }}" class="btn btn-success btn-sm">Edit</a>
                                <form action="{{ route('kamar.destroy', $kamar->id_kamar) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data kamar {{ $kamar->id_kamar }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {$('#tableKamar').DataTable();
    });
</script>
@endpush