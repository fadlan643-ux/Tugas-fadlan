<!DOCTYPE html>
<html>
<head>
    <title>Penilaian Kinerja Karyawan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            padding: 30px;
        }

        .container {
            max-width: 700px;
            margin: auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        input[type="text"], input[type="submit"] {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            margin-bottom: 20px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        input[type="submit"] {
            background-color: #3498db;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        table, th, td {
            border: 1px solid #ccc;
        }

        th {
            background-color: #f0f0f0;
        }

        th, td {
            padding: 12px;
            text-align: center;
        }

        .grade-A { color: green; font-weight: bold; }
        .grade-B { color: blue; font-weight: bold; }
        .grade-C { color: orange; font-weight: bold; }
        .grade-D { color: red; font-weight: bold; }
    </style>
</head>
<body>

<div class="container">
    <h2>Penilaian Kinerja Karyawan</h2>

    <form method="post">
        <label>Masukkan nilai karyawan (pisahkan dengan koma):</label>
        <input type="text" name="nilai" placeholder="Contoh: 60,85,70,90,50" required>
        <input type="submit" name="proses" value="Proses Nilai">
    </form>

    <?php
    if (isset($_POST['proses'])) {
        $input = $_POST['nilai'];
        $nilai_array = explode(",", $input);

        echo "<table>";
        echo "<tr><th>No</th><th>Nilai</th><th>Nilai Huruf</th><th>Keterangan</th></tr>";

        for ($i = 0; $i < count($nilai_array); $i++) {
            $nilai = (int)trim($nilai_array[$i]);
            $huruf = "";
            $keterangan = "";
            $kelas = "";

            // Percabangan if-else bersarang
            if ($nilai >= 85) {
                $huruf = "A";
                $keterangan = "Sangat Baik";
                $kelas = "grade-A";
            } else if ($nilai >= 70) {
                $huruf = "B";
                $keterangan = "Baik";
                $kelas = "grade-B";
            } else if ($nilai >= 60) {
                $huruf = "C";
                $keterangan = "Cukup";
                $kelas = "grade-C";
            } else {
                $huruf = "D";
                $keterangan = "Kurang";
                $kelas = "grade-D";
            }

            $no = $i + 1;
            echo "<tr>
                    <td>$no</td>
                    <td>$nilai</td>
                    <td class='$kelas'>$huruf</td>
                    <td>$keterangan</td>
                  </tr>";
        }

        echo "</table>";
    }
    ?>
</div>

</body>
</html>