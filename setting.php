<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Documen</title>
    <style>
        #kembali{
            color: blue;
        }
    </style>
</head>
<body>
    <h1>Setting</h1>
    <form action="">
        <p>
            <label for="">Urut Berdasarkan : </label>
            <label for=""><input type="radio" name="urut" id="tanggal" value="tanggal" checked required> Tanggal</label>
            <label for=""><input type="radio" name="urut" id="nominal" value="nominal"required> Nominal</label>
        </p>
        <p>
            <label for="">Arah : </label>
            <label for=""><input type="radio" name="arah" id="ascending" value="ascending" checked required> Ascending</label>
            <label for=""><input type="radio" name="arah" id="descending" value="descending" required> Descending</label>
        </p>

        <button type="submit" name="btnSubmit" value="Simpan">Simpan</button>
    </form>
    <br>
    <a href="index.php" id="kembali"><< Kembali</a>
</body>
</html>