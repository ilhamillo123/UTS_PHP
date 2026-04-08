<?php


    include "proses.php";

    $login_message = "";
    if(isset($_POST['kirim'])){

    $username=$_POST["username"];
    $password=$_POST["password"];

    $sql="SELECT * FROM users WHERE  
    username='$username' AND 
    password='$password' ";
    

  $result=$db->query($sql);
  if($result->num_rows > 0){
    header("location:landing-page.php");
    exit;
  }else{
    $login_message = "akun tidak di temukan";
  }
  }

  if(isset($_POST["daftar"])){
    header("location:register.php");
  }

  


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
  <div class="dasar">
    <div class="bungkus">
        <h1>login</h1>
        <i><?=$login_message ?></i>
        <form action="index.php" method="POST">
            <p class="username"> username : <input type="text" name="username" placeholder="ketik di sini"></p>
            <p class="password"> password : <input type="text" name="password" placeholder="ketik di sini"></p>
            <div class="opsi">
                    <button type="submit" name="kirim">KIRIM</button>
                    <br>
                    <button type="submit" name="daftar">DAFTAR</button>
            </div>
        </form>
    </div>
  </div>
</body>
</html>