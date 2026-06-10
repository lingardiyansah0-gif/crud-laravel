<!DOCTYPE html>
<html>
<head>
    <title>Edit Mahasiswa - RAW SQL</title>
</head>
<body>

<h2>Edit Mahasiswa (RAW SQL)</h2>

<form action="/raw/update/{{ $mahasiswa->id }}" method="POST">
    @csrf
    <input type="text" name="nama" value="{{ $mahasiswa->nama }}" required>
    <input type="text" name="nim" value="{{ $mahasiswa->nim }}" required>
    <input type="text" name="jurusan" value="{{ $mahasiswa->jurusan }}" required>
    <button type="submit">Update</button>
    <a href="/raw">Batal</a>
</form>

</body>
</html>