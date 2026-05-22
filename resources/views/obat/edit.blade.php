<!DOCTYPE html>
<html>
<head>
    <title>Edit Obat</title>
</head>
<body>

<h1>Edit Data Obat</h1>

<form action="{{ route('obat.update', $obat->id) }}" method="POST">

    @csrf
    @method('PUT')

    <input type="text"
           name="nama"
           value="{{ $obat->nama }}"
           placeholder="Nama">

    <br><br>

    <input type="text"
           name="kode"
           value="{{ $obat->kode }}"
           placeholder="Kode">

    <br><br>

    <select name="jenis">

        <option value="obat"
            {{ $obat->jenis == 'obat' ? 'selected' : '' }}>
            Obat
        </option>

        <option value="bahan"
            {{ $obat->jenis == 'bahan' ? 'selected' : '' }}>
            Bahan
        </option>

        <option value="alat"
            {{ $obat->jenis == 'alat' ? 'selected' : '' }}>
            Alat
        </option>

    </select>

    <br><br>

    <input type="number"
           name="stok"
           value="{{ $obat->stok }}"
           placeholder="Stok">

    <br><br>

    <input type="text"
           name="satuan"
           value="{{ $obat->satuan }}"
           placeholder="Satuan">

    <br><br>

    <input type="number"
           name="harga"
           value="{{ $obat->harga }}"
           placeholder="Harga">

    <br><br>

    <input type="date"
           name="expired_date"
           value="{{ $obat->expired_date }}">

    <br><br>

    <button type="submit">
        Update
    </button>

</form>

</body>
</html>