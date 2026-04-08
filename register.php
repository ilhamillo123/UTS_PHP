<?php
 include "proses.php";
if($db->connect_error){
    echo "gagal";
}


    $register_message="";
    $pesan_message="";

if(isset($_POST["kirim"])){
    header("location:index.php");
    }



if(isset($_POST['daftar'])){
    $username=$_POST['username'];
    $password=$_POST['password'];

    if($username == "" || $password == ""){
        $pesan_message="username dan password tidak boleh kosong";
    }else{

    $sql= "INSERT INTO users ( username , password) VALUES ('$username','$password')";

    if($db->query($sql)){
        $register_message="BERHASIL MASUK";
    }else{
        $register_message="GAGAL MASUK";
    }
    }

};
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="landing-pagi.css">
</head>
<body>
    <div class="bungkus">
        <h1>register</h1>
        <I><?= $register_message ?></I>
        <I><?= $pesan_message ?></I>
        <form action="register.php" method="POST">
            <p class="username"> username : <input type="text" name="username" placeholder="ketik di sini"></p>
            <p class="password"> password : <input type="text" name="password" placeholder="ketik di sini"></p>
            <div class="opsi">
                <button type="submit" name="kirim">LOGIN</button>
                    <br>
                <button type="submit" name="daftar">DAFTAR</button>
            </div>
        </form>
    </div>
</body>
</html>