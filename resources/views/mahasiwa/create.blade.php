<form action="{{ route('mahasiswa.store') }}" method="POST"> 
    @csrf 
    <input type="text" name="nama" placeholder="Nama" required> 
    <input type="text" name="nim" placeholder="NIM" required> 
    <input type="email" name="email" placeholder="Email" required> 
    <button type="submit">Simpan</button> 
</form>