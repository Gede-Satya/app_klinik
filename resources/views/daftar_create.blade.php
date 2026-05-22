@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-7">
            
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                
                <div class="card-header bg-white border-bottom py-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-primary bg-opacity-10 p-2 rounded-3 text-primary d-inline-flex">
                            <i class="bi bi-person-plus-fill fs-4"></i>
                        </div>
                        <div>
                            <h5 class="card-title mb-0 fw-bold text-dark">Tambah Pendaftaran Pasien</h5>
                            <small class="text-muted">Isi formulir di bawah ini dengan lengkap dan benar</small>
                        </div>
                    </div>
                </div>

                <div class="card-body p-4">
                    <form action="{{ route('daftar.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-4">
                            <label for="pasien_id" class="form-label fw-semibold text-secondary d-flex align-items-center gap-2">
                                <i class="bi bi-person text-primary"></i> Pilih Pasien
                            </label>
                            <select name="pasien_id" id="pasien_id" class="form-select form-select-lg rounded-3 @error('pasien_id') is-invalid @enderror" required>
                                <option value="" selected disabled>-- Pilih Pasien --</option>
                                @foreach ($pasien as $item)
                                    <option value="{{ $item->id }}" {{ old('pasien_id') == $item->id ? 'selected' : '' }}>
                                        {{ $item->nama }}
                                    </option>
                                @endforeach
                            </select>
                            @error('pasien_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="poli_id" class="form-label fw-semibold text-secondary d-flex align-items-center gap-2">
                                <i class="bi bi-hospital text-primary"></i> Pilih Poli Tujuan
                            </label>
                            <select name="poli_id" id="poli_id" class="form-select form-select-lg rounded-3 @error('poli_id') is-invalid @enderror" required>
                                <option value="" selected disabled>-- Pilih Poli --</option>
                                @foreach ($poli as $item)
                                    <option value="{{ $item->id }}" {{ old('poli_id') == $item->id ? 'selected' : '' }}>
                                        {{ $item->nama_poli }}
                                    </option>
                                @endforeach
                            </select>
                            @error('poli_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="keluhan" class="form-label fw-semibold text-secondary d-flex align-items-center gap-2">
                                <i class="bi bi-chat-left-text text-primary"></i> Keluhan Utama
                            </label>
                            <textarea name="keluhan" id="keluhan" class="form-control rounded-3 @error('keluhan') is-invalid @enderror" rows="4" placeholder="Tuliskan keluhan atau gejala awal yang dirasakan pasien..." required>{{ old('keluhan') }}</textarea>
                            @error('keluhan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr class="text-muted opacity-25 my-4">

                        <div class="d-flex justify-content-between align-items-center">
                            <a href="{{ route('daftar.index') }}" class="btn btn-light border px-4 rounded-pill fw-medium text-secondary d-flex align-items-center gap-2">
                                <i class="bi bi-arrow-left"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-primary px-4 rounded-pill fw-medium shadow-sm d-flex align-items-center gap-2">
                                <i class="bi bi-check-circle-fill"></i> Simpan Pendaftaran
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>

<style>
    .form-select-lg, .form-control {
        font-size: 0.95rem;
        border-color: #dee2e6;
    }
    /* Efek fokus input yang lebih lembut khas dashboard modern */
    .form-select:focus, .form-control:focus {
        border-color: #86b7fe;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
    }
    .form-label {
        font-size: 0.9rem;
    }
</style>
@endsection