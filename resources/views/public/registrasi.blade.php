<div class="container-regist">
    <h2>Registrasi</h2>

@if(session('success'))
    <p style="color:green;">{{ session('success') }}</p>
@endif

<form method="POST" action="/registrasi/store">
    @csrf

    <input type="hidden" name="pangkalan" value="{{ $pangkalan }}">

    <label>Pilih Tiket:</label><br>
    <select name="tiket_id" required>
        <option value="">-- Pilih Tiket --</option>
        @foreach($tikets as $t)
            <option value="{{ $t->id }}">
                {{ $t->kategori }} 
                (Anak: Rp {{ number_format($t->h_peranak) }} 
                | Dewasa: Rp {{ number_format($t->h_dewasa) }})
            </option>
        @endforeach
    </select><br><br>

    <label>Nama:</label><br>
    <input type="text" name="nama" required><br><br>

    <label>Alamat:</label><br>
    <input type="text" name="alamat" required><br><br>

    <label>Jumlah anak:</label><br>
    <input type="number" name="anak" required><br><br>

    <label>Jumlah dewasa:</label><br>
    <input type="number" name="dewasa" required><br><br>
    
    <label>No HP:</label><br>
    <input type="text" name="no_hp" required><br><br>

    <button type="submit">Daftar</button>
</form>
</div>