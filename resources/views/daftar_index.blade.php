@extends('layouts.app_modern')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-12">
            
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                
                <div class="card-header bg-white border-bottom border-light-subtle p-4 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
                    <div>
                        <h5 class="card-title mb-1 fw-bold text-dark d-flex align-items-center gap-2">
                            <span class="p-2 bg-primary-subtle text-primary rounded-3 d-inline-flex align-items-center">
                                <i class="bi bi-person-lines-fill fs-5"></i>
                            </span>
                            Data Pendaftaran Pasien
                        </h5>
                        <p class="text-muted small mb-0 ms-1">Kelola dan pantau antrean pendaftaran pasien hari ini</p>
                    </div>
                    <div>
                        <a href="{{ route('daftar.create') }}" class="btn btn-primary px-4 py-2 rounded-3 d-inline-flex align-items-center gap-2 fw-semibold shadow-sm btn-create-animation">
                            <i class="bi bi-plus-lg"></i> Tambah Pendaftaran
                        </a>
                    </div>
                </div>

                <div class="card-body p-0 bg-white">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 custom-table">
                            <thead class="table-light text-secondary text-uppercase fs-7 fw-bold border-bottom" style="letter-spacing: 0.8px;">
                                <tr>
                                    <th class="ps-4 py-3 text-center" style="width: 70px;">No</th>
                                    <th class="py-3">Informasi Pasien</th>
                                    <th class="py-3">Poli Tujuan</th>
                                    <th class="py-3">Keluhan</th>
                                    <th class="text-center pe-4 py-3" style="width: 160px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pendaftaran as $index => $item)
                                    <tr>
                                        <td class="ps-4 text-center fw-medium text-muted">
                                            {{ $pendaftaran->firstItem() + $index }}
                                        </td>
                                        
                                        <td>
                                            <div class="fw-bold text-dark mb-0 fs-6">{{ $item->pasien->nama }}</div>
                                            <span class="badge bg-light text-secondary border mt-1">
                                                ID: #{{ $item->id }}
                                            </span>
                                        </td>
                                        
                                        <td>
                                            <span class="badge badge-poli px-3 py-2 rounded-pill fw-semibold">
                                                <i class="bi bi-building me-1"></i> {{ $item->poli->nama_poli }}
                                            </span>
                                        </td>
                                        
                                        <td>
                                            <p class="mb-0 text-muted text-truncate text-wrap-custom" title="{{ $item->keluhan }}">
                                                {{ $item->keluhan }}
                                            </p>
                                        </td>
                                        
                                        <td class="text-center pe-4">
                                            <div class="d-flex justify-content-center gap-2">
                                                <a href="{{ route('daftar.show', $item->id) }}" class="btn-action btn-action-view" title="Detail">
                                                    <i class="bi bi-eye-fill"></i>
                                                </a>
                                                
                                                <a href="{{ route('daftar.edit', $item->id) }}" class="btn-action btn-action-edit" title="Edit">
                                                    <i class="bi bi-pencil-square"></i>
                                                </a>
                                                
                                                <form action="{{ route('daftar.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data pendaftaran ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn-action btn-action-delete" title="Hapus">
                                                        <i class="bi bi-trash3-fill"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-5 bg-light-subtle">
                                            <div class="py-5">
                                                <div class="mb-3">
                                                    <i class="bi bi-clipboard2-x display-3 text-muted text-opacity-50"></i>
                                                </div>
                                                <h5 class="fw-bold text-dark-emphasis mb-1">Belum Ada Data Pendaftaran</h5>
                                                <p class="text-muted small mx-auto" style="max-width: 360px;">
                                                    Belum ada pasien yang terdaftar untuk hari ini. Silakan tambahkan data baru melalui tombol pendaftaran.
                                                </p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card-footer bg-white px-4 py-3 border-top border-light-subtle d-flex justify-content-between align-items-center">
                    <small class="text-muted">
                        Menampilkan {{ $pendaftaran->firstItem() ?? 0 }} sampai {{ $pendaftaran->lastItem() ?? 0 }} dari {{ $pendaftaran->total() }} pendaftaran
                    </small>
                    <div>
                        {{ $pendaftaran->links() }}
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<style>
    .fs-7 {
        font-size: 0.75rem !important;
    }
    .custom-table > :not(caption) > * > * {
        padding: 1.1rem 0.75rem;
    }
    .custom-table tbody tr {
        transition: background-color 0.2s ease;
    }
    .text-wrap-custom {
        max-width: 260px; 
        font-size: 0.9rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .bg-primary-subtle {
        background-color: rgba(13, 110, 253, 0.12) !important;
        color: #0d6efd !important;
    }
    .badge-poli {
        background-color: rgba(13, 110, 253, 0.08);
        color: #0d6efd;
        border: 1px solid rgba(13, 110, 253, 0.15);
    }
    .btn-create-animation {
        transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1);
    }
    .btn-create-animation:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(13, 110, 253, 0.25) !important;
    }
    .btn-action {
        width: 34px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        background-color: #ffffff;
        font-size: 0.95rem;
        transition: all 0.2s ease;
        text-decoration: none;
    }
    .btn-action-view { color: #0d6efd; }
    .btn-action-view:hover { background-color: #0d6efd; color: #ffffff; border-color: #0d6efd; }
    
    .btn-action-edit { color: #ffc107; }
    .btn-action-edit:hover { background-color: #ffc107; color: #000000; border-color: #ffc107; }
    
    .btn-action-delete { color: #dc3545; }
    .btn-action-delete:hover { background-color: #dc3545; color: #ffffff; border-color: #dc3545; }
</style>
@endsection