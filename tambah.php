<?php
if(isset($_POST['simpan'])){
    $tanggal = $_POST['tanggal'];
    $nominal = $_POST['nominal'];

    $data = [];

    // ambil data lama
    if(isset($_COOKIE['transaksi'])){
        $rows = explode(";", $_COOKIE['transaksi']);

        foreach($rows as $row){
            if($row != ""){
                list($tgl, $nom) = explode("|", $row);
                $data[$tgl] = $nom;
            }
        }
    }

    // overwrite
    $data[$tanggal] = $nominal;

    // gabungkan jadi string lagi
    $string = "";
    foreach($data as $tgl => $nom){
        $string .= $tgl . "|" . $nom . ";";
    }

    setcookie("transaksi", $string, time()+3600);

    header("Location: index.php");
}
?>

<style>
    body {
        font-family:'Segoe UI',sans-serif;
        background:#f5f7fa;
        margin:0;padding:20px;
        color:#333;
    }
    .container {
    max-width:500px;
    margin:auto;
    background:#fff;
    padding:25px;
    border-radius:12px;
    box-shadow:0 4px 12px rgba(0,0,0,0.08);
    } 
    h2 {
        margin-top:0;
    }
    input{
        width:100%;
        padding:10px;
        margin-top:5px;
        margin-bottom:15px;
        border-radius:8px;
        border:1px solid #ddd;
    }
    .btn{
        padding:10px;
        border:none;
        border-radius:8px;
        background:#4a90e2;
        color:#fff;
        cursor:pointer;
    } 
    .btn:hover{
        background:#357abd;
    }
    a{
        color:#4a90e2;
        text-decoration:none;
        }
</style>

<div class="container">
    <h2>Tambah Data</h2>

    <form method="POST">
        <label>Tanggal:</label><br>
        <input type="date" name="tanggal" required><br><br>

        <label>Nominal:</label><br>
        <input type="number" name="nominal" required><br><br>

        <button type="submit" name="simpan">Simpan</button>
    </form>

    <br>
    <a href="index.php">Kembali</a>
</div>
