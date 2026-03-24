<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Sistem Rapor</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background-color: #f4f6f9;
        }

        /* Navbar */
        .navbar {
            background-color: #2c3e50;
            color: white;
            padding: 15px;
            text-align: center;
            font-size: 20px;
        }

        /* Container */
        .container {
            padding: 20px;
        }

        /* Card */
        .card {
            background: white;
            padding: 20px;
            margin: 15px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            display: inline-block;
            width: 250px;
            text-align: center;
        }

        .card h3 {
            margin-bottom: 10px;
        }

        .card a {
            text-decoration: none;
            color: white;
            background: #3498db;
            padding: 8px 15px;
            border-radius: 5px;
            display: inline-block;
            margin-top: 10px;
        }

        .card a:hover {
            background: #2980b9;
        }

        /* Footer */
        .footer {
            text-align: center;
            padding: 10px;
            margin-top: 30px;
            background: #2c3e50;
            color: white;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <div class="navbar">
        Dashboard Sistem Pengolahan Rapor
    </div>

    <!-- Content -->
    <div class="container">
        <h2>Selamat Datang 👋</h2>
        <p>Pilih menu di bawah ini:</p>

        <!-- Menu Cards -->
        <div class="card">
            <h3>Data Siswa</h3>
            <p>Kelola data siswa</p>
            <a href="#">Buka</a>
        </div>

        <div class="card">
            <h3>Nilai</h3>
            <p>Input & lihat nilai</p>
            <a href="#">Buka</a>
        </div>

        <div class="card">
            <h3>Rapor</h3>
            <p>Lihat laporan rapor</p>
            <a href="#">Buka</a>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        © 2026 Sistem Rapor Siswa
    </div>

</body>
</html>