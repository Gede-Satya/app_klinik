@extends('layouts.app_modern', ['title' => 'Data Pasien'])

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-12">
            
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
                        <div>
                            <h4 class="fw-bold mb-1 text-dark">Data Pasien</h4>
                            <p class="text-muted small mb-0">Kelola dan lihat daftar seluruh pasien yang terdaftar.</p>
                        </div>
                        
                        <div class="d-flex flex-column flex-sm-row gap-2">
                            <form class="d-flex" method="GET" action="">
                                <div class="input-group shadow-sm">
                                    <input class="form-control border-end-0 bg-light" 
                                           type="text" 
                                           name="q" 
                                           placeholder="Cari Nama / No Pasien..." 
                                           value="{{ request('q') }}" 
                                           aria-label="Search">
                                    <button class="btn border border-start-0 bg-light text-primary" type="submit">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-search" viewBox="0 0 16 16">
                                            <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/>
                                        </svg>
                                    </button>
                                </div>
                            </form>

                            <a href="/pasien/create" class="btn btn-primary shadow-sm d-flex align-items-center justify-content-center gap-2 px-3">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-plus-circle" viewBox="0 0 16 16">
                                  <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                                  <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4z"/>
                                </svg>
                                Tambah Pasien
                            </a>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle border">
                            <thead class="table-light text-muted">
                                <tr>
                                    <th class="text-center" width="5%">No</th>
                                    <th>No Pasien</th>
                                    <th>Nama Lengkap</th>
                                    <th>Gender</th>
                                    <th>Usia</th>
                                    <th>Foto</th>
                                    <th>Alamat</th>
                                    <th class="text-center" width="15%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="border-top-0">
                                @forelse ($pasien as $item)
                                    <tr>
                                        <td class="text-center text-muted">{{ $loop->iteration }}</td>
                                        <td><span class="badge bg-primary bg-opacity-10 text-primary px-2 py-1">{{ $item->no_pasien }}</span></td>
                                        <td class="fw-semibold text-dark">{{ $item->nama }}</td>
                                        <td>{{ $item->jenis_kelamin }}</td>
                                        <td>{{ $item->umur }} Tahun</td>
                                        <td>
                                            <img src="/storage/images/{{ $item->foto ?? '0.png' }}" 
                                                 alt="foto" 
                                                 class="rounded-circle object-fit-cover shadow-sm border" 
                                                 style="width: 45px; height: 45px;">
                                        </td>
                                        <td class="text-muted small text-truncate" style="max-width: 200px;">
                                            {{ $item->alamat }}
                                        </td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-1">
                                                <a href="/pasien/{{ $item->id }}/edit" class="btn btn-warning btn-sm text-dark px-3">
                                                    Edit
                                                </a>
                                                <form action="/pasien/{{ $item->id }}" method="post" class="d-inline" onsubmit="return confirm('Data pasien ini akan dihapus permanen. Lanjutkan?');">
                                                    @csrf
                                                    @method('delete')
                                                    <button class="btn btn-danger btn-sm px-3" type="submit">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-5 text-muted">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="currentColor" class="bi bi-inbox text-light mb-3" viewBox="0 0 16 16">
                                                <path d="M4.98 4a.5.5 0 0 0-.39.188L1.54 8H6a.5.5 0 0 1 .5.5 1.5 1.5 0 1 0 3 0A.5.5 0 0 1 10 8h4.46l-3.05-3.812A.5.5 0 0 0 11.02 4H4.98zm-1.17-.437A1.5 1.5 0 0 1 4.98 3h6.04a1.5 1.5 0 0 1 1.17.563l3.7 4.625A.5.5 0 0 1 16 8.5V13a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V8.5a.5.5 0 0 1 .11-.312l3.7-4.625zM3.81 8.5 1.5 11.385V13a1 1 0 0 0 1 1h11a1 1 0 0 0 1-1v-1.615L12.19 8.5H10.5a2.5 2.5 0 0 1-5 0H3.81z"/>
                                            </svg>
                                            <p class="mb-0">Belum ada data pasien yang ditemukan.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-end mt-3">
                        {!! $pasien->links() !!}
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection