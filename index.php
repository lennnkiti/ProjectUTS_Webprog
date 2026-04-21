<?php
$data = [];

if(isset($_COOKIE['transaksi'])){
    $rows = explode(";", $_COOKIE['transaksi']);

    foreach($rows as $row){
        if($row != ""){
            list($tgl, $nominal) = explode("|", $row);
            $data[$tgl] = $nominal;
        }
    }
}

// setting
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

<style>
    body {
        font-family:'Segoe UI',sans-serif;
        background:#f5f7fa;
        margin:0;
        padding:20px;
        color:#333;
    }
    .container {
        max-width:800px;
        margin:auto;
        background:#fff;
        padding:25px;
        border-radius:12px;
        box-shadow:0 4px 12px rgba(0,0,0,0.08);
    } 
    h2 {
        margin-top:0;
        font-weight:600;
    }
    a {
        text-decoration:none;
        color:#4a90e2;
        font-weight:500;
        text-align: center;
    } 
    a:hover{
        text-decoration:underline;
    }
    .nav{
        margin-bottom:15px;
    }
    table{
        width:100%;
        border-collapse:collapse;
        margin-top:15px;
    }
    th,td{
        padding:10px;text-align:left;
        } 
    th{
        background:#f0f2f5;
        } 
    tr:nth-child(even){
        background:#fafafa;
        } 
    tr:hover{
        background:#eef4ff;
        }
</style>

<div class="container">
    <h2>Data Transaksi</h2>

    [<a href="tambah.php">Tambah</a>] |
    [<a href="setting.php">Setting</a>]
</div>

<hr>

<?php if(empty($data)): ?>
    <p>Belum ada data</p>
<?php else: ?>
<table border="1">
<tr>
    <th>Tanggal</th>
    <th>Nominal</th>
</tr>

<?php foreach($data as $tgl => $nominal): ?>
<tr>
    <td><?= date("d M Y", strtotime($tgl)) ?></td>
    <td>Rp <?= number_format($nominal,0,',','.') ?></td>
</tr>
<?php endforeach; ?>

</table>
<?php endif; ?>