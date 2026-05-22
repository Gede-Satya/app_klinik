@extends('layouts.app_modern')

@section('content')

<div class="row">

    <!-- Welcome -->
    <div class="col-12">

        <div class="card bg-primary text-white shadow-sm">

            <div class="card-body">

                <h3 class="mb-2">
                    Selamat Datang, {{ Auth::user()->name }}
                </h3>

                <p class="mb-0">
                    Sistem Manajemen Klinik Gigi
                </p>

            </div>

        </div>

    </div>

</div>

<div class="row mt-4">

    <!-- Total Pasien -->
    <div class="col-md-3">

        <div class="card shadow-sm">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <h6 class="text-muted">
                            Total Pasien
                        </h6>

                        <h3>
                            {{ \App\Models\Pasien::count() }}
                        </h3>

                    </div>

                    <i class="ti ti-users fs-1 text-primary"></i>

                </div>

            </div>

        </div>

    </div>

    <!-- Total Poli -->
    <div class="col-md-3">

        <div class="card shadow-sm">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <h6 class="text-muted">
                            Total Poli
                        </h6>

                        <h3>
                            {{ \App\Models\Poli::count() }}
                        </h3>

                    </div>

                    <i class="ti ti-building-hospital fs-1 text-success"></i>

                </div>

            </div>

        </div>

    </div>

    <!-- Total Obat -->
    <div class="col-md-3">

        <div class="card shadow-sm">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <h6 class="text-muted">
                            Total Obat
                        </h6>

                        <h3>
                            {{ \App\Models\Obat::count() }}
                        </h3>

                    </div>

                    <i class="ti ti-pill fs-1 text-danger"></i>

                </div>

            </div>

        </div>

    </div>

    <!-- Total Stock -->
    <div class="col-md-3">

        <div class="card shadow-sm">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <h6 class="text-muted">
                            Total Stock
                        </h6>

                        <h3>
                            {{ \App\Models\Obat::sum('stok') }}
                        </h3>

                    </div>

                    <i class="ti ti-barcode fs-1 text-warning"></i>

                </div>

            </div>

        </div>

    </div>

</div>

<div class="row mt-4">

    <!-- Menu Cepat -->
    <div class="col-md-6">

        <div class="card shadow-sm">

            <div class="card-header">
                Menu Cepat
            </div>

            <div class="card-body">

                <div class="d-grid gap-3">

                    <a href="/pasien" class="btn btn-primary">
                        Data Pasien
                    </a>

                    <a href="/daftar" class="btn btn-success">
                        Pendaftaran
                    </a>

                    <a href="/obat" class="btn btn-danger">
                        Master Obat
                    </a>

                    <a href="/scan-stock" class="btn btn-warning">
                        Scan Stock Obat
                    </a>

                </div>

            </div>

        </div>

    </div>

    <!-- Info -->
    <div class="col-md-6">

        <div class="card shadow-sm">

            <div class="card-header">
                Informasi Sistem
            </div>

            <div class="card-body">

                <p>
                    Sistem ini digunakan untuk:
                </p>

                <ul>

                    <li>
                        Manajemen pasien klinik gigi
                    </li>

                    <li>
                        Pendaftaran pasien
                    </li>

                    <li>
                        Monitoring stock obat
                    </li>

                    <li>
                        Scan barcode stock masuk
                    </li>

                    <li>
                        Pengelolaan data poli
                    </li>

                </ul>

            </div>

        </div>

    </div>

</div>

@endsection