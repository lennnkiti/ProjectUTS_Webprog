<?php
$data = [];
    if(isset($_COOKIE['transaksi'])){
        //setcookie("transaksi","",time()-3600); -->kalau mau hapus cookie
        $data = $_COOKIE['transaksi'];
    }

    // Declaration
    $sort_by = $_COOKIE['sort_by'] ?? 'tanggal';
    $order = $_COOKIE['order'] ?? 'asc';

    // sorting
    if($sort_by == 'tanggal'){
        if($order == 'asc'){
            ksort($data);
        } else {
            krsort($data);
        }
    } else {
        if($order == 'asc'){
            asort($data);
        } else {
            arsort($data);
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project WEBPROG</title>
    <style type = "text/css">
        body {font-family: 'Segoe UI', sans-serif;}
        a {text-decoration:none; color:blue;}
        a:hover {text-decoration: underline}
    </style>
</head>
<body>
    [<a href="tambah.php">Tambah Transaksi</a>] &nbsp; &nbsp; &nbsp;[<a href="setting.php">Setting</a>]
    <hr>
    
    <?php
    if(empty($data)) {
        echo "<p>Belum ada data</p>";
    } else {
        echo "<ul>";
        foreach($data as $tgl => $nominal) {
            $tanggal = date('d M Y', strtotime($tgl));
            $nominal = number_format($nominal,0,',','.');
            echo "<li> $tanggal - Rp $nominal </li>";
        }
        echo "</ul>";
    }
    ?>
</body>
</html>