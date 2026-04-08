<?php 
include "proses.php";
$pesan_message="";
if(isset($_POST["simpan"])){
    $jenis=$_POST["jenis"];
    $tanggal=$_POST["tanggal"];
    $jumlah=$_POST["jumlah"];
    $keterangan=$_POST["keterangan"];


    $sql= "INSERT INTO transaksi (jenis,tanggal,jumlah,keterangan) values 
    ('$jenis','$tanggal','$jumlah','$keterangan')";


    if($db->query($sql)){
        header("location: landing-page.php");
        exit();
    }else{
        echo "gagal cuyy";

    }
    }
    if(isset($_POST['hapus'])){
        $id_hapus = $_POST['id_hapus'];
        $sql ="DELETE FROM transaksi WHERE id_transaksi='$id_hapus'";
        if($db->query($sql)){
            $pesan_message="berhasil";

        }{
            $pesan_message="gagal";
        }

    }

function saldo() {
include "proses.php";
    
    $total_saldo = 0;

    $query="SELECT 
    SUM(CASE WHEN jenis='pemasukan' THEN jumlah ELSE  0 END)-
    SUM(CASE WHEN jenis='pengeluaran' THEN jumlah ELSE  0 END)
    as total_saldo
    from transaksi";
   
    $total=$db->query($query);
    $jumlah=$total->fetch_assoc();

    $total_saldo=$jumlah['total_saldo'];
     echo number_format($total_saldo);
    
}
function id_transaksi(){
    include "proses.php";
    $sql= "SELECT * FROM transaksi";
    $result=$db->query($sql);

    while ($row = $result->fetch_assoc()) {
        echo $row['id_transaksi'];
        echo "<br>";
    }
}

function tanggal(){
    include "proses.php";
    $sql= "SELECT * FROM transaksi";
    $result=$db->query($sql);

    while ($row = $result->fetch_assoc()) {
        echo $row['tanggal'];
        echo "<br>";
    }

}
function jenis(){
    include "proses.php";
    $sql= "SELECT * FROM transaksi";
    $result=$db->query($sql);

    while ($row = $result->fetch_assoc()) {
        echo $row['jenis'];
        echo "<br>";
    }

}
function jumlah(){
    include "proses.php";
    $sql= "SELECT * FROM transaksi";
    $result=$db->query($sql);

    while ($row = $result->fetch_assoc()) {
        echo $row['jumlah'];
        echo "<br>";
    }

}
function keterangan(){
    include "proses.php";
    $sql= "SELECT * FROM transaksi";
    $result=$db->query($sql);

    while ($row = $result->fetch_assoc()) {
        echo $row['keterangan'];
        echo "<br>";
    }

}

function edit(){
    include "proses.php";
    $sql= "SELECT * FROM transaksi";
    $result=$db->query($sql);

    while ($row = $result->fetch_assoc()) {
        echo "<a href=\"update.php?id=" . $row['id_transaksi'] . "\">Edit</a>";
    }
}

$sql = "SELECT * FROM transaksi";
$result = $db->query($sql);

$data_transaksi = [];
while ($row = $result->fetch_assoc()) {
    $data_transaksi[] = $row;
}


$laporan = laporanBulanan($data_transaksi);

function laporanBulanan($data){
    $hasil = [];

    foreach($data as $row){
        $bulan = substr($row['tanggal'], 0, 7);

      
        if(!isset($hasil[$bulan])){
            $hasil[$bulan] = [
                "pemasukan" => 0,
                "pengeluaran" => 0
            ];
        }

        if($row['jenis'] == 'pemasukan'){
            $hasil[$bulan]['pemasukan'] += $row['jumlah'];
        } else {
            $hasil[$bulan]['pengeluaran'] += $row['jumlah'];
        }
    }

    return $hasil;
}


     

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title> <link rel="stylesheet" href="landing-pagi.css">
</head>
<body>
    <div class="container">
    <nav>
        <H2>UANG KAS</H2>
    </nav>
    <section>
    <header>
        <div class="header-content">
                <div class="#data1"><a href="#saldo">saldo</a></div>
                <div class="#data2"><a href="#transaksi">transaksi</a></div>
                <div class="#data3"><a href="#daftar-transaksi">daftar transaksi</a></div>
                <div class="#data4"><a href="#delate">delate</a></div>
                <div class="#data5"><a href="#bulanan">laporan bulanan</a></div>
            </div>
        </div>
    </header>
    </section>

    <section>
    <main id="saldo">
        <div class="proses">
                <div class="uang"><h1>Saldo Anda</h1></div>
                <div class="saldo"><p>Rp.<?php saldo(); ?></p></div>
        </div>
    </main >
    </section>

    <section>
    <div id="transaksi" class="hero" >
        <div class="transaksi">
                <form method="POST"action="landing-page.php">
                    <div>
                        <p>keterangan</p>
                        <input type="text" name="keterangan" class="keterangan" placeholder="ketik di sini">
                        
                    </div>

                    <div>
                        <p>tanggal</p>
                        <input type="date" name="tanggal">
                    </div>

                    <div>
                        <p>jenis</p>
                        <select name="jenis">
                            <option value="pemasukan">pemasukan</option>
                            <option value="pengeluaran">pengeluaran</option>
                        </select>
                    </div>

                    <div>
                       
                        <p>jumlah</p>
                        <input type="number" name="jumlah">
                    </div>
                    
                    <div>
                       
                        <button type="submit" name="simpan">simpan</button>
                    </div>
                </form>
        </div>
    </div>
    </section>

    <section>
    <footer id="daftar-transaksi">
        <div class="list">
            <i>id_transaksi</i>
            <?php id_transaksi();?>
        </div>

        <div class="list">
            <i>TANGGAL</i>
            <?php tanggal();?>
        </div>

        <div class="list">
            <i>JENIS</i>
            <?php jenis();?>
        </div>

        <div class="list">
            <i>JUMLAH</i>
            <?php jumlah();?>
        </div>

        <div class="list">
            <i>KETERANGAN</i>
            <?php keterangan();?>
        </div>

        <div class="list">
            <i>ID_USER</i>
            <?php edit();?>
        </div>

</footer>
    </section>



  <section>
        <div class="delate" id="delate">
            <div>
                <form action="landing-page.php" method="POST" enctype="multipart/form-data">
                    <?= $pesan_message ?>
                    <p>MASUKKAN ID</p>
                    <input type="text" name="id_hapus" >
                    <button type="submit" name="hapus"> HAPUS</button>
                </form>
           
                
           </div>
        </div>
    </section>

   <div class="bulanan" id="bulanan">
    <h2>Laporan Bulanan</h2>

    <?php if(!empty($laporan)): ?>
        <table border="1" cellpadding="10" cellspacing="0">
            <thead>
                <tr>
                    <th>Bulan</th>
                    <th>Pemasukan</th>
                    <th>Pengeluaran</th>
                    <th>Saldo</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($laporan as $bulan => $data): ?>
                    <tr>
                        <td><?= $bulan ?></td>
                        <td>Rp <?= number_format($data['pemasukan'], 0, ',', '.') ?></td>
                        <td>Rp <?= number_format($data['pengeluaran'], 0, ',', '.') ?></td>
                        <td>
                            Rp <?= number_format($data['pemasukan'] - $data['pengeluaran'], 0, ',', '.') ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Tidak ada data</p>
    <?php endif; ?>
    </div>
</body>
</html> 