//<?php
//session_start();
//include 'function.php';

//$username = $_POST['username'];
//$password = $_POST['password'];

//$query = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username' AND password='$password'");
//$data = mysqli_fetch_array($query);

//if ($data) {
//    $_SESSION['username'] = $data['username'];
//    $_SESSION['level'] = $data['level']; // jika pakai level
//    header("Location: dashboard.php");
//} else {
//    echo "<script>alert('Login gagal! Periksa kembali username dan password.');window.location='index.php';</script>";
//}
//?>

<?php 
session_start(); 
include 'function.php'; // pastikan file ini menghubungkan ke database 
$username = $_POST['username']; 
$password = $_POST['password']; 
$query = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username' AND password='$password'"); 
$data = mysqli_fetch_assoc($query); 


   if ($data) { $_SESSION['username'] = $data['username']; 
    $_SESSION['level'] = $data['level']; 
    if ($data['level'] === 'admin') {
        header("Location: dashboard.php"); exit; 
    } elseif ($data['level'] === 'user') { 
        header("Location: dashboardUser.php"); exit; 
    } else { 
        echo "Level tidak dikenali."; 
        } 
            } else { 
                echo "<script>alert('Login gagal: username atau password salah!');window.location='index.php';</script>"; } ?>