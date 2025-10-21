<!DOCTYPE html>
<html>
<head>
    <title>Daftar Kehadiran Karyawan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #eef2f3;
            padding: 20px;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
        }

        textarea {
            width: 100%;
            height: 120px;
            margin-bottom: 15px;
            font-size: 16px;
            padding: 10px;
        }

        input[type="submit"] {
            background-color: #3498db;
            color: white;
            padding: 10px;
            width: 100%;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 10px;
            border: 1px solid #ccc;
            text-align: center;
        }

        th {
            background-color: #f5f5f5;
        }

        .hadir {
            color: green;
            font-weight: bold;
        }

        .izin {
            color: orange;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Daftar Kehadiran Karyawan</h2>
    <form method="post">
        <label>Masukkan nama karyawan (pisahkan dengan koma):</label>
        <textarea name="nama_input" placeholder="Contoh: Fadlan, Idrus, satrio, , zakir" required></textarea>
        <input type="submit" name="submit" value="Tampilkan Kehadiran">
    </form>

    <?php
    if (isset($_POST['submit'])) {
        $input = $_POST['nama_input'];
        $nama_karyawan = explode(",", $input);

        echo "<table>";
        echo "<tr><th>No</th><th>Nama Karyawan</th><th>Status Kehadiran</th></tr>";

        for ($i = 0; $i < count($nama_karyawan); $i++) {
            $no = $i + 1;
            $nama = trim($nama_karyawan[$i]);

            // Cek nomor urut genap/ganjil
            if ($no % 2 == 0) {
                $status = "<span class='hadir'>Hadir</span>";
            } else {
                $status = "<span class='izin'>Izin</span>";
            }

            echo "<tr><td>$no</td><td>$nama</td><td>$status</td></tr>";
        }

        echo "</table>";
    }
    ?>
</div>

</body>
</html>