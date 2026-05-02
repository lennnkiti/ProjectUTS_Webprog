<?php
    if(isset($_POST['simpan'])){
        $sort_by = $_POST['sort_by'];
        $order = $_POST['order'];

        setcookie("sort_by", $sort_by, time()+3600);
        setcookie("order", $order, time()+3600);

        $pesan = '<p class="head";>Data berhasil disimpan</p>';
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project WEBPROG</title>
    <style>
        body {font-family: 'Segoe UI', sans-serif;}
        h1 {font-weight: bold;}

        a {color: blue; text-decoration: none;}
        a:visited {color: blue; text-decoration: none;}
        
        .head {color: red;}
    </style>
</head>
<body>
    
    <h1>Setting</h1>
    <?php 
        if (isset($_POST['simpan'])){
            echo $pesan;
            } 
    ?>
    <form method="POST">
        <p>
            Urut berdasarkan:
            <label for="tanggal"><input id="tanggal" type="radio" name="sort_by" value="tanggal" checked> Tanggal</label>
            <label for="nominal"><input id="nominal" type="radio" name="sort_by" value="nominal"> Nominal<br></label>

            Arah:
             <label for="asc"><input id="asc" type="radio" name="order" value="asc" checked> Ascending</label>
             <label for="desc"><input id="desc" type="radio" name="order" value="desc"> Descending</label><br><br>

            <button type="submit" name="simpan">Simpan</button> <br>
        </p>
    </form>
    <a href="index.php"><< Kembali</a>
</body>
</html>
