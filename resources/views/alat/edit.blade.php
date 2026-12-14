@extends('layouts.admin')

@section('title', 'Edit Alat')

@section('content')
<div class="card card-lab">
    <div class="card-body p-4">
        <h4 class="fw-bold mb-4">Edit Data Peralatan</h4>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('alat.update', $alat) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">ID Alat</label>
                    <input type="text" name="id_alat"
                           class="form-control @error('id_alat') is-invalid @enderror"
                           value="{{ old('id_alat', $alat->id_alat) }}" required>
                    @error('id_alat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Gambar</label>
                    <input type="file" name="gambar"
                           class="form-control @error('gambar') is-invalid @enderror"
                           accept="image/*">
                    @error('gambar')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    @if($alat->gambar)
                        <img src="{{ asset('storage/' . $alat->gambar) }}"
                             class="img-thumbnail mt-2"
                             style="max-height:120px">
                    @endif
                </div>

                <div class="col-md-6">
                    <label class="form-label">Nama Alat</label>
                    <input type="text" name="nama_alat"
                           class="form-control @error('nama_alat') is-invalid @enderror"
                           value="{{ old('nama_alat', $alat->nama_alat) }}" required>
                    @error('nama_alat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Jenis</label>
                    <input type="text" name="jenis"
                           class="form-control @error('jenis') is-invalid @enderror"
                           value="{{ old('jenis', $alat->jenis) }}" required>
                    @error('jenis')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Kondisi</label>
                    <select name="kondisi"
                            class="form-select @error('kondisi') is-invalid @enderror" required>
                        <option value="">-- Pilih Kondisi --</option>
                        <option value="Baik" @selected(old('kondisi', $alat->kondisi) === 'Baik')>Baik</option>
                        <option value="Rusak Ringan" @selected(old('kondisi', $alat->kondisi) === 'Rusak Ringan')>Rusak Ringan</option>
                        <option value="Rusak Berat" @selected(old('kondisi', $alat->kondisi) === 'Rusak Berat')>Rusak Berat</option>
                    </select>
                    @error('kondisi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Lokasi</label>
                    <input type="text" name="lokasi"
                           class="form-control @error('lokasi') is-invalid @enderror"
                           value="{{ old('lokasi', $alat->lokasi) }}" required>
                    @error('lokasi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Harga (Rp)</label>
                    <input type="number" step="0.01" name="harga"
                           class="form-control @error('harga') is-invalid @enderror"
                           value="{{ old('harga', $alat->harga) }}" min="0"
                           placeholder="Contoh: 4500000">
                    @error('harga')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Stok</label>
                    <input type="number" name="stok"
                           class="form-control @error('stok') is-invalid @enderror"
                           value="{{ old('stok', $alat->stok ?? 0) }}" min="0">
                    @error('stok')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" rows="4"
                              class="form-control @error('deskripsi') is-invalid @enderror"
                              placeholder="Deskripsi singkat produk (opsional)">{{ old('deskripsi', $alat->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button class="btn btn-lab">Update</button>
                <a href="{{ route('alat.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection