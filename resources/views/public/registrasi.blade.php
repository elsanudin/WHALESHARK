<div class="container-regist">
    <h2>registrations</h2>
@if(session('success'))
    <p style="color:green;">{{ session('success') }}</p>
@endif

<form method="POST" action="/registrasi/store">
    @csrf

    <input type="hidden" name="pangkalan" value="{{ $pangkalan }}">

    <label>Nama:</label><br>
    <input type="text" name="nama" required><br><br>
    <label>Alamat:</label><br>
    <input type="text" name="alamat" required><br><br>
    <label>Jumlah anak:</label><br>
    <input type="number" name="anak" required><br><br>
    <label>Jumlah dewasa:</label><br>
    <input type="number" name="dewasa" required><br><br>
    
    <label>No HP:</label><br>
    <input type="number" name="no_hp" required><br><br>

    <button type="submit">Daftar</button>
</form>
</div>