<!DOCTYPE html>
<html>
<head>
    <title>Data Nilai</title>
    <style>
        body {
            font-family: Arial;
            background-color: #f4f6f9;
            margin: 0;
        }

        .navbar {
            background-color: #2c3e50;
            color: white;
            padding: 15px;
            text-align: center;
        }

        .container {
            padding: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: center;
        }

        th {
            background-color: #3498db;
            color: white;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        .btn {
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 5px;
            color: white;
        }

        .edit {
            background-color: orange;
        }

        .hapus {
            background-color: red;
        }

        .tambah {
            background-color: green;
            margin-bottom: 10px;
            display: inline-block;
        }
    </style>
</head>
<body>

<div class="navbar">
    Data Nilai Siswa
</div>

<div class="container">

    <h2>Daftar Nilai</h2>

    <a href="#" class="btn tambah">+ Tambah Nilai</a>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Siswa</th>
            <th>Mata Pelajaran</th>
            <th>Nilai</th>
            <th>Aksi</th>
        </tr>

        <tr>
            <td>1</td>
            <td>Andi</td>
            <td>Matematika</td>
            <td>90</td>
            <td>
                <a href="#" class="btn edit">Edit</a>
                <a href="#" class="btn hapus">Hapus</a>
            </td>
        </tr>

        <tr>
            <td>2</td>
            <td>Budi</td>
            <td>Bahasa Indonesia</td>
            <td>85</td>
            <td>
                <a href="#" class="btn edit">Edit</a>
                <a href="#" class="btn hapus">Hapus</a>
            </td>
        </tr>

    </table>

</div>

</body>
</html>