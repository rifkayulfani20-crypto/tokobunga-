<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
</head>
<body>

<h2>Data Mahasiswa</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>Nama</th>
        <th>NIM</th>
        <th>Jurusan</th>
    </tr>

    @foreach($data as $mhs)
    <tr>
        <td>{{ $mhs['nama'] }}</td>
        <td>{{ $mhs['nim'] }}</td>
        <td>{{ $mhs['jurusan'] }}</td>
    </tr>
    @endforeach

</table>

</body>
</html>