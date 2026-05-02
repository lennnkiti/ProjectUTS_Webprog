<?php
if(isset($_POST['simpan'])){
    $tanggal = $_POST['tanggal'];
    $nominal = $_POST['nominal'];

    setcookie("transaksi[".$tanggal."]", $nominal, time()+3600);
    $pesan = '<p class="head";>Data berhasil ditambah</p>';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project WEBPROG</title>
    <style>
        body {font-family: 'Segoe UI', sans-serif}
        h1 {font-weight: bold;}

        a {color: blue; text-decoration: none;}
        a:visited {color: blue; text-decoration: none;}

        .head {color: red;}
    </style>
    </style>
</head>
<body>
    <h1>Tambah Transaksi</h1>
    <?php 
        if (isset($_POST['simpan'])){
            echo $pesan;
            } 
    ?>

    <form method="POST">
        <label>Tanggal:</label><br>
        <input type="date" name="tanggal" required><br><br>

        <label>Nominal:</label><br>
        <input type="number" name="nominal" required><br><br>

        <button type="submit" name="simpan">Simpan</button>
    </form>

    <br>
    <a href="index.php"><< Kembali</a>
</body>
</html>