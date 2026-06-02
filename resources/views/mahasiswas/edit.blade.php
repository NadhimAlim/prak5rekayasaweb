<form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST"> 
    @csrf 
    @method('PUT') 
    <input type="text" name="nama" value="{{ $mahasiswa->nama }}" required> 
    <input type="text" name="nim" value="{{ $mahasiswa->nim }}" required> 
    <input type="email" name="email" value="{{ $mahasiswa->email }}" required> 
    <button type="submit">Update</button> 
</form>