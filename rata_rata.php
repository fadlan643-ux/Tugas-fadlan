<!DOCTYPE html>
<html>
<head>
    <title>Hitung Rata-Rata Nilai Siswa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            padding: 20px;
        }

        .container {
            background: white;
            max-width: 500px;
            margin: auto;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
        }

        input[type="number"] {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            box-sizing: border-box;
        }

        input[type="submit"] {
            background-color: #4CAF50;
            color: white;
            padding: 10px;
            width: 100%;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .result {
            margin-top: 20px;
            padding: 15px;
            background-color: #e9ffe9;
            border: 1px solid #b2ffb2;
            border-radius: 5px;
        }

        .fail {
            background-color: #ffe9e9;
            border: 1px solid #ffb2b2;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Form Nilai Siswa</h2>
    <form method="post" action="">
        <?php
        // Tampilkan 5 input nilai
        for ($i = 1; $i <= 5; $i++) {
            echo "<label>Nilai Siswa $i:</label>";
            echo "<input type='number' name='nilai[]' min='0' max='100' required>";
        }
        ?>
        <input type="submit" name="submit" value="Hitung Rata-Rata">
    </form>

    <?php
    if (isset($_POST['submit'])) {
        $nilai = $_POST['nilai'];
        $total = 0;

        // Jumlahkan nilai menggunakan perulangan for
        for ($i = 0; $i < count($nilai); $i++) {
            $total += $nilai[$i];
        }

        // Hitung rata-rata
        $rataRata = $total / count($nilai);

        // Tampilkan hasil
        $kelas = ($rataRata >= 75) ? "Lulus ✅" : "Tidak Lulus ❌";
        $classStyle = ($rataRata >= 75) ? "result" : "result fail";

        echo "<div class='$classStyle'>";
        echo "<p><strong>Rata-rata nilai:</strong> " . number_format($rataRata, 2) . "</p>";
        echo "<p><strong>Keterangan:</strong> $kelas</p>";
        echo "</div>";
    }