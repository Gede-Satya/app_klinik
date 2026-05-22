@extends('layouts.app_modern', ['title' => 'Data Obat'])

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-12">
            
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                
                <div class="card-header bg-white border-bottom border-light-subtle p-4 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
                    <div>
                        <h4 class="fw-bold mb-1 text-dark d-flex align-items-center gap-2">
                            <span class="p-2 bg-primary-subtle text-primary rounded-3 d-inline-flex align-items-center">
                                <i class="bi bi-capsule fs-5"></i>
                            </span>
                            Data Obat Klinik Gigi
                        </h4>
                        <p class="text-muted small mb-0 ms-1">Pantau ketersediaan stok obat, bahan medis, dan alat klinik</p>
                    </div>
                    <div>
                        <a href="{{ route('obat.create') }}" class="btn btn-primary px-4 py-2 rounded-3 d-inline-flex align-items-center gap-2 fw-semibold shadow-sm btn-add-animation">
                            <i class="bi bi-plus-lg"></i> Tambah Obat
                        </a>
                    </div>
                </div>

                <div class="card-body p-0 bg-white">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 custom-table">
                            <thead class="table-light text-secondary text-uppercase fs-7 fw-bold border-bottom" style="letter-spacing: 0.8px;">
                                <tr>
                                    <th class="ps-4 py-3 text-center" style="width: 60px;">No</th>
                                    <th class="py-3">Nama Obat</th>
                                    <th class="py-3">Kode</th>
                                    <th class="py-3">Jenis</th>
                                    <th class="py-3 text-center" style="width: 120px;">Stok</th>
                                    <th class="py-3">Satuan</th>
                                    <th class="py-3">Harga</th>
                                    <th class="py-3">Expired</th>
                                    <th class="text-center pe-4 py-3" style="width: 160px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($obats as $obat)
                                    <tr>
                                        <td class="ps-4 text-center fw-medium text-muted">
                                            {{ $loop->iteration }}
                                        </td>

                                        <td class="fw-bold text-dark fs-6">
                                            {{ $obat->nama }}
                                        </td>

                                        <td>
                                            <span class="font-monospace text-secondary fw-semibold">{{ $obat->kode }}</span>
                                        </td>

                                        <td>
                                            <span class="badge badge-jenis {{ $obat->jenis }} px-3 py-2 rounded-pill fw-semibold text-uppercase fs-7">
                                                {{ ucfirst($obat->jenis) }}
                                            </span>
                                        </td>

                                        <td class="text-center">
                                            @if($obat->stok <= 10)
                                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle fw-bold px-2.5 py-1.5 w-100 fs-7">
                                                    {{ $obat->stok }} <small class="fw-normal d-block" style="font-size: 10px;">Kritis</small>
                                                </span>
                                            @else
                                                <span class="fw-semibold text-dark">{{ $obat->stok }}</span>
                                            @endif
                                        </td>

                                        <td class="text-secondary small">
                                            {{ $obat->satuan }}
                                        </td>

                                        <td class="fw-semibold text-dark-emphasis">
                                            Rp {{ number_format($obat->harga, 0, ',', '.') }}
                                        </td>

                                        <td>
                                            <span class="text-muted small">
                                                <i class="bi bi-calendar-event me-1"></i> {{ $obat->expired_date }}
                                            </span>
                                        </td>

                                        <td class="text-center pe-4">
                                            <div class="d-flex justify-content-center gap-2">
                                                <a href="{{ route('obat.edit', $obat->id) }}" class="btn-action btn-action-edit" title="Edit Data">
                                                    <i class="bi bi-pencil-square"></i>
                                                </a>

                                                <form action="{{ route('obat.destroy', $obat->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data obat ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn-action btn-action-delete" title="Hapus Data">
                                                        <i class="bi bi-trash3-fill"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center py-5 bg-light-subtle">
                                            <div class="py-5">
                                                <div class="mb-3">
                                                    <i class="bi bi-capsule-thrashed display-3 text-muted text-opacity-50"></i>
                                                </div>
                                                <h5 class="fw-bold text-dark-emphasis mb-1">Data Obat Belum Tersedia</h5>
                                                <p class="text-muted small mx-auto" style="max-width: 360px;">
                                                    Belum ada rekam data obat yang dimasukkan ke dalam sistem klinik.
                                                </p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                @if(method_exists($obats, 'links') && $obats->hasPages())
                    <div class="card-footer bg-white px-4 py-3 border-top border-light-subtle">
                        {{ $obats->links() }}
                    </div>
                @endif

            </div>
        </div>
    </div>
</div>

<style>
    .fs-7 {
        font-size: 0.72rem !important;
    }
    .custom-table > :not(caption) > * > * {
        padding: 1.1rem 0.75rem;
    }
    .custom-table tbody tr {
        transition: background-color 0.2s ease;
    }
    
    /* Soft Background Badge Jenis Obat */
    .badge-jenis.obat {
        background-color: rgba(25, 135, 84, 0.1) !important;
        color: #198754 !important;
        border: 1px solid rgba(25, 135, 84, 0.15);
    }
    .badge-jenis.bahan {
        background-color: rgba(253, 126, 20, 0.1) !important;
        color: #fd7e14 !important;
        border: 1px solid rgba(253, 126, 20, 0.15);
    }
    .badge-jenis.alat {
        background-color: rgba(111, 66, 193, 0.1) !important;
        color: #6f42c1 !important;
        border: 1px solid rgba(111, 66, 193, 0.15);
    }

    .bg-primary-subtle {
        background-color: rgba(13, 110, 253, 0.12) !important;
        color: #0d6efd !important;
    }

    /* Animasi Hover Tombol Tambah */
    .btn-add-animation {
        transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1);
    }
    .btn-add-animation:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(13, 110, 253, 0.25) !important;
    }

    /* Minimalist Action Buttons */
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
    .btn-action-edit { color: #ffc107; }
    .btn-action-edit:hover { background-color: #ffc107; color: #000000; border-color: #ffc107; }
    
    .btn-action-delete { color: #dc3545; }
    .btn-action-delete:hover { background-color: #dc3545; color: #ffffff; border-color: #dc3545; }
</style>
@endsection