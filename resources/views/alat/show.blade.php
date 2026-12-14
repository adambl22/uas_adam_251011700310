@extends('layouts.admin')

@section('title', 'Detail Alat')

@section('content')
<div class="card card-lab">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold mb-0">Detail Peralatan</h4>
            <a href="{{ route('alat.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                @if($alat->gambar)
                    <img src="{{ asset('storage/' . $alat->gambar) }}"
                         class="img-fluid rounded border"
                         alt="{{ $alat->nama_alat }}">
                @else
                    <img src="https://placehold.co/600x400/e2e8f0/475569?text=No+Image"
                         class="img-fluid rounded border" alt="No Image">
                @endif
            </div>

            <div class="col-md-8">
                <table class="table table-bordered">
                    <tr>
                        <th style="width:220px">ID Alat</th>
                        <td>{{ $alat->id_alat }}</td>
                    </tr>
                    <tr>
                        <th>Nama Alat</th>
                        <td>{{ $alat->nama_alat }}</td>
                    </tr>
                    <tr>
                        <th>Jenis</th>
                        <td>{{ $alat->jenis }}</td>
                    </tr>
                    <tr>
                        <th>Kondisi</th>
                        <td>{{ $alat->kondisi }}</td>
                    </tr>
                    <tr>
                        <th>Lokasi</th>
                        <td>{{ $alat->lokasi }}</td>
                    </tr>
                    <tr>
                        <th>Harga</th>
                        <td>
                            @if($alat->harga)
                                Rp {{ number_format($alat->harga, 0, ',', '.') }}
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Stok</th>
                        <td>{{ $alat->stok ?? 0 }}</td>
                    </tr>
                    <tr>
                        <th>Deskripsi</th>
                        <td>{{ $alat->deskripsi ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Dibuat</th>
                        <td>{{ $alat->created_at->format('d-m-Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Diupdate</th>
                        <td>{{ $alat->updated_at->format('d-m-Y H:i') }}</td>
                    </tr>
                </table>

                <a href="{{ route('alat.edit', $alat) }}" class="btn btn-warning">Edit</a>
            </div>
        </div>
    </div>
</div>
@endsection