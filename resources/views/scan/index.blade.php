@extends('layouts.app_modern')

@section('content')

<style>
    .pulse-icon-bg {
        width: 80px;
        height: 80px;
        background-color: #e9ecef;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
        position: relative;
    }
    .pulse-ring {
        position: absolute;
        width: 100%;
        height: 100%;
        border: 3px solid #0d6efd;
        border-radius: 50%;
        animation: pulse-animation 1.5s infinite ease-out;
    }
    @keyframes pulse-animation {
        0% { transform: scale(1); opacity: 0.8; }
        100% { transform: scale(1.6); opacity: 0; }
    }
    .scanner-input:focus {
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
        border-color: #0d6efd;
        background-color: #fff !important;
    }
</style>

<div class="container d-flex align-items-center justify-content-center" style="min-height: 70vh;">
    <div class="w-100" style="max-width: 450px;">
        
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 d-flex align-items-center" role="alert" id="alert-msg">
                <svg class="bi flex-shrink-0 me-2" width="24" height="24" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                </svg>
                <div>{{ session('success') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4 d-flex align-items-center" role="alert" id="alert-msg">
                <svg class="bi flex-shrink-0 me-2" width="24" height="24" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"/>
                </svg>
                <div>{{ session('error') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-body p-4 p-md-5 text-center">
                
                <div class="pulse-icon-bg mb-4 text-primary">
                    <div class="pulse-ring"></div>
                    <svg width="40" height="40" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                    </svg>
                </div>
                
                <h3 class="fw-bold text-dark mb-2">Scan Stock Obat</h3>
                <p class="text-secondary small mb-4">
                    Arahkan scanner ke barcode obat. Sistem akan memproses data secara otomatis.
                </p>

                <form action="/scan-stock" method="POST" id="scanForm">
                    @csrf
                    <input type="text"
                           name="barcode"
                           id="barcode"
                           autofocus
                           autocomplete="off"
                           class="form-control form-control-lg text-center bg-light border-2 py-3 rounded-3 scanner-input"
                           placeholder="Menunggu Scan Barcode...">
                    
                    <div class="mt-4 d-flex align-items-center justify-content-center text-success small fw-bold">
                        <div class="spinner-grow spinner-grow-sm text-success me-2" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        Scanner Aktif & Siap
                    </div>
                </form>

            </div>
        </div>

    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const input = document.getElementById('barcode');
        const alertMsg = document.getElementById('alert-msg');

        // Submit otomatis saat scanner selesai membaca barcode
        input.addEventListener('change', function() {
            if (this.value.trim() !== "") {
                this.form.submit();
            }
        });

        // UX Trick: Paksa input agar selalu fokus
        document.addEventListener('click', function(e) {
            // Jangan paksa fokus jika user sedang mengklik tombol close alert
            if(!e.target.closest('.btn-close')) {
                input.focus();
            }
        });

        // (Opsional) Otomatis hilangkan alert setelah 4 detik
        if (alertMsg) {
            setTimeout(() => {
                // Menggunakan class Bootstrap bawaan untuk menyembunyikan alert
                let bsAlert = new bootstrap.Alert(alertMsg);
                bsAlert.close();
            }, 4000);
        }
    });
</script>

@endsection