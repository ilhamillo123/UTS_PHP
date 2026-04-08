<?php
include "proses.php";
$id = $_GET['id'];
$sql = "SELECT * FROM transaksi WHERE id_transaksi='$id'";
$result = $db->query($sql); 
$data = $result->fetch_assoc();

if(isset($_POST['update'])){
    $jenis = $_POST['jenis'];
    $tanggal = $_POST['tanggal'];
    $jumlah = $_POST['jumlah'];

    $sql = "UPDATE transaksi
    SET jenis='$jenis', tanggal='$tanggal', jumlah='$jumlah'
    WHERE id_transaksi='$id'";
    if($db->query($sql) === TRUE){
        header("location:landing-page.php");
    }else{
        echo "Error updating record: " . $db->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h3>Update Data</h3>

<form method="POST" >
    <input type="hidden" name="id" value="<?= $data['id_transaksi']; ?>">

    <p>Jenis</p>
    <select name="jenis">
        <option value="pemasukan">pemasukan</option>
        <option value="pengeluaran">pengeluaran</option>
    </select>

    <p>Tanggal</p>
    <input type="date" name="tanggal" value="<?= $data['tanggal']; ?>">

    <p>Jumlah</p>
    <input type="number" name="jumlah" value="<?= $data['jumlah']; ?>">

    <br><br>
    <button type="submit" name="update">Simpan</button>
</form>
    
</body>
</html>