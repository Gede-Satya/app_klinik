@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Tambah Pendaftaran Pasien</div>
                <div class="card-body">
                    <form action="/daftar" method="POST">
                        @csrf
                        <div class="form-group mb-3">
                            <label for="pasien_id">Pilih Pasien</label>
                            <select name="pasien_id" id="pasien_id" class="form-control" required>
                                <option value="">-- Pilih Pasien --</option>
                                @foreach ($pasien as $item)
                                    <option value="{{ $item->id }}">{{ $item->nama }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label for="poli_id">Pilih Poli</label>
                            <select name="poli_id" id="poli_id" class="form-control" required>
                                <option value="">-- Pilih Poli --</option>
                                @foreach ($poli as $item)
                                    <option value="{{ $item->id }}">{{ $item->nama_poli }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label for="keluhan">Keluhan</label>
                            <textarea name="keluhan" id="keluhan" class="form-control" rows="3" required></textarea>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="/daftar" class="btn btn-secondary">Kembali</a>
                            <button type="submit" class="btn btn-primary">Simpan Pendaftaran</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection