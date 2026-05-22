<h1>Scan Stok Obat</h1>

@if(session('success'))
    <p>{{ session('success') }}</p>
@endif

@if(session('error'))
    <p>{{ session('error') }}</p>
@endif

<form action="/stok/tambah" method="POST">

    @csrf

    <input type="text"
           name="barcode"
           placeholder="Scan Barcode">

    <input type="number"
           name="jumlah"
           placeholder="Jumlah">

    <button type="submit">
        Tambah Stok
    </button>

</form>