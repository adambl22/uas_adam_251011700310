@extends('layouts.admin')

@section('title', 'Data Peralatan Lab')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
@endpush

@section('content')
<div class="card card-lab">
    <div class="card-body p-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <h4 class="fw-bold mb-0">Data Peralatan Laboratorium</h4>
                <small class="text-muted">CRUD Data Peralatan Lab — NIM 251011700310</small>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('alat.create') }}" class="btn btn-lab">
                    + Tambah Alat
                </a>
                <a href="{{ route('alat.pdf') }}" class="btn btn-outline-danger">
                    Export PDF
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table id="tabel-alat" class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>ID Alat</th>
                        <th>Nama Alat</th>
                        <th>Jenis</th>
                        <th>Kondisi</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Lokasi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($alats as $alat)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                @if($alat->gambar)
                                    <img src="{{ asset('storage/' . $alat->gambar) }}" width="70" height="50" style="object-fit:cover" class="rounded border">
                                @else
                                    <span class="badge bg-secondary">No Image</span>
                                @endif
                            </td>
                            <td>{{ $alat->id_alat }}</td>
                            <td>{{ $alat->nama_alat }}</td>
                            <td>{{ $alat->jenis }}</td>
                            <td>
                                @php
                                    $badge = match($alat->kondisi) {
                                        'Baik' => 'bg-success',
                                        'Rusak Ringan' => 'bg-warning text-dark',
                                        'Rusak Berat' => 'bg-danger',
                                        default => 'bg-secondary',
                                    };
                                @endphp
                                <span class="badge {{ $badge }}">{{ $alat->kondisi }}</span>
                            </td>
                            <td>
                                @if($alat->harga)
                                    Rp {{ number_format($alat->harga, 0, ',', '.') }}
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>{{ $alat->stok ?? 0 }}</td>
                            <td>{{ $alat->lokasi }}</td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('alat.show', $alat) }}" class="btn btn-info text-white">Lihat</a>
                                    <a href="{{ route('alat.edit', $alat) }}" class="btn btn-warning">Edit</a>
                                    <form action="{{ route('alat.destroy', $alat) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Hapus data {{ $alat->nama_alat }}?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center text-muted">Belum ada data.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(function () {
        $('#tabel-alat').DataTable({
            language: {
                url: 'https://cdn.datatables.net/plug-ins/1.13.8/i18n/id.json'
            }
        });
    });
</script>
@endpush