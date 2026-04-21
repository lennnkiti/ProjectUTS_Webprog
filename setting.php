<?php
if(isset($_POST['simpan'])){
    $sort_by = $_POST['sort_by'];
    $order = $_POST['order'];

    setcookie("sort_by", $sort_by, time()+3600);
    setcookie("order", $order, time()+3600);

    header("Location: index.php");
}
?>

<style>
    body {
        font-family:'Segoe UI',sans-serif;
        background:#f5f7fa;margin:0;
        padding:20px;color:#333;
    }
    .container {
        max-width:500px;
        margin:auto;background:#fff;
        padding:25px;border-radius:12px;
        box-shadow:0 4px 12px rgba(0,0,0,0.08);
    } 
    h2 {
        margin-top:0;
    }
    .btn{
        padding:10px;
        border:none;border-radius:8px;
        background:#4a90e2;color:#fff;
        cursor:pointer;
    } 
    .btn:hover{
        background:#357abd;
    }
    a{
        color:#4a90e2;text-decoration:none;
    }
    .radio-group{
        margin-bottom:15px;
    }

</style>


<div class="container">
    <h2>Setting</h2>

    <form method="POST">

    <div class="radio-group">
        <p>Urut berdasarkan:</p>
        <input type="radio" name="sort_by" value="tanggal" checked> Tanggal<br>
        <input type="radio" name="sort_by" value="nominal"> Nominal<br>
    </div>
    
    <div class="radio-group">
        <p>Urutan:</p>
        <input type="radio" name="order" value="asc" checked> Ascending<br>
        <input type="radio" name="order" value="desc"> Descending<br><br>
    </div>
    
    <button type="submit" name="simpan">Simpan</button>

    </form>

    <br>
    <a href="index.php">Kembali</a>
</div>
