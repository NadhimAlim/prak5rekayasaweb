<form action="{{ route('mahasiswas.update', $mahasiswa->id) }}" method="POST"> 
    @csrf 
    @method('PUT') 
    
    <div>
        <label>Nama:</label>
        <input type="text" name="nama" value="{{ $mahasiswa->nama }}" required> 
    </div>

    <div>
        <label>NIM:</label>
        <input type="text" name="nim" value="{{ $mahasiswa->nim }}" required> 
    </div>

    <div>
        <label>Email:</label>
        <input type="email" name="email" value="{{ $mahasiswa->email }}" required> 
    </div>

    <button type="submit">Update Data</button> 
</form>