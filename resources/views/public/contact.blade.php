@extends('layouts.public')

@section('title', 'Contact — LabMart')

@section('content')

<section class="hero-section">
    <div class="container position-relative text-center">
        <h1 class="fw-bold display-5 mb-3">Hubungi Kami</h1>
        <p class="lead mb-0">Ada pertanyaan? Kami siap membantu Anda</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-5">
                <h3 class="section-title mb-4">Informasi Kontak</h3>

                <div class="d-flex mb-4">
                    <div class="feature-icon me-3 flex-shrink-0"><i class="bi bi-geo-alt"></i></div>
                    <div>
                        <h6 class="fw-bold mb-1">Alamat</h6>
                        <p class="text-muted mb-0 small">Jl. Puspitek Raya No. 10, Serpong,<br>Tangerang Selatan, Banten 15310</p>
                    </div>
                </div>
                <div class="d-flex mb-4">
                    <div class="feature-icon me-3 flex-shrink-0"><i class="bi bi-telephone"></i></div>
                    <div>
                        <h6 class="fw-bold mb-1">Telepon</h6>
                        <p class="text-muted mb-0 small">(021) 742 7010</p>
                    </div>
                </div>
                <div class="d-flex mb-4">
                    <div class="feature-icon me-3 flex-shrink-0"><i class="bi bi-envelope"></i></div>
                    <div>
                        <h6 class="fw-bold mb-1">Email</h6>
                        <p class="text-muted mb-0 small">info@labmart.id</p>
                    </div>
                </div>
                <div class="d-flex mb-4">
                    <div class="feature-icon me-3 flex-shrink-0"><i class="bi bi-clock"></i></div>
                    <div>
                        <h6 class="fw-bold mb-1">Jam Operasional</h6>
                        <p class="text-muted mb-0 small">Senin – Jumat: 08.00 – 17.00 WIB<br>Sabtu: 08.00 – 13.00 WIB</p>
                    </div>
                </div>

                <div class="p-4 rounded-4 mt-4" style="background:linear-gradient(135deg,#f0fdfa,#e0f2fe)">
                    <h6 class="fw-bold mb-2"><i class="bi bi-info-circle me-1"></i> Butuh Konsultasi?</h6>
                    <p class="small text-muted mb-0">Tim kami siap membantu Anda memilih peralatan laboratorium yang tepat sesuai kebutuhan.</p>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="p-4 p-md-5 bg-white rounded-4 shadow-sm">
                    <h3 class="section-title mb-4">Kirim Pesan</h3>

                    @if(session('success'))
                        <div class="alert alert-success">
                            <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('public.contact.send') }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
                                       value="{{ old('nama') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email') }}" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Subjek</label>
                                <input type="text" name="subjek" class="form-control @error('subjek') is-invalid @enderror"
                                       value="{{ old('subjek') }}" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Pesan</label>
                                <textarea name="pesan" rows="5" class="form-control @error('pesan') is-invalid @enderror"
                                          required>{{ old('pesan') }}</textarea>
                            </div>
                        </div>
                        <button class="btn btn-primary-lm mt-4">
                            <i class="bi bi-send me-1"></i> Kirim Pesan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection