<!DOCTYPE html>
<html>
<head>
    <title>Edit Mahasiswa - Query Builder</title>
</head>
<body>

<h2>Edit Mahasiswa (Query Builder)</h2>

<form action="/qb/update/{{ $mahasiswa->id }}" method="POST">
    @csrf
    <input type="text" name="nama" value="{{ $mahasiswa->nama }}" required>
    <input type="text" name="nim" value="{{ $mahasiswa->nim }}" required>
    <input type="text" name="jurusan" value="{{ $mahasiswa->jurusan }}" required>
    <button type="submit">Update</button>
    <a href="/qb">Batal</a>
</form>

</body>
</html>