<form action="{{ route('obat.store') }}" method="POST">

    @csrf

    <input type="text"
           name="nama"
           placeholder="Nama Obat">

    <br><br>

    <input type="text"
           name="kode"
           placeholder="Kode Obat">

    <br><br>

    <input type="text"
           name="barcode"
           placeholder="Barcode">

    <br><br>

    <select name="jenis">
        <option value="obat">Obat</option>
        <option value="bahan">Bahan</option>
        <option value="alat">Alat</option>
    </select>

    <br><br>


    <input type="text"
           name="satuan"
           placeholder="Satuan">

    <br><br>

    <input type="number"
           name="harga"
           placeholder="Harga">

    <br><br>

    <label>Tanggal Masuk</label>

    <input type="date"
           name="tanggal_masuk">

    <br><br>

    <label>Expired Date</label>

    <input type="date"
           name="expired_date">

    <br><br>

    <button type="submit">
        Simpan
    </button>

</form>