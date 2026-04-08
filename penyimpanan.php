<?php
$root=mysqli_connect("localhost","root","","login_db"); 

$username=$_POST['username'];
$password=$_POST['password'];

$quary=mysqli_query($root,"SELECT *FROM users
 WHERE username='$username' AND password='$password'");
if(mysqli_num_rows($quary)>0){
    echo "Login Berhasil";
    header("location:landing-page.php");
} else {
    echo "daftar akun";
}


?>