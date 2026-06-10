<!DOCTYPE html>
<html>
<head>
    <title>CRUD RAW SQL</title>
</head>
<body>

<h2>CRUD RAW SQL</h2>

<form action="/raw/store" method="POST">
    @csrf
    <input type="text" name="nama" placeholder="Nama" required>
    <input type="text" name="nim" placeholder="NIM" required>
    <input type="text" name="jurusan" placeholder="Jurusan" required>
    <button type="submit">Tambah</button>
</form>

<hr>

<table border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>NIM</th>
        <th>Jurusan</th>
        <th>Aksi</th>
    </tr>
    @foreach($mahasiswa as $m)
    <tr>
        <td>{{ $m->id }}</td>
        <td>{{ $m->nama }}</td>
        <td>{{ $m->nim }}</td>
        <td>{{ $m->jurusan }}</td>
        <td>
            <a href="/raw/edit/{{ $m->id }}">Edit</a> |
            <a href="/raw/delete/{{ $m->id }}" onclick="return confirm('Yakin hapus?')">Hapus</a>
        </td>
    </tr>
    @endforeach
</table>

</body>
</html>