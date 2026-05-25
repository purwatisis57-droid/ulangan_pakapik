<?php
include 'koneksi.php';
if (isset($_POST['daftar'])){
  $username=$_POST['username'];
  $email=$_POST['email'];
  $password=$_POST['password'];
  
  $query="INSERT INTO tb_users (username,email,password) VALUES ('$username','$email','$password')";
  $eksekusi=mysqli_query($conn,$query);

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
  
</body>
</html>
<form action="daftar.php" method="POST">
  <label for="username">username</label>
  <input type="text" name="username" placeholder="username" required><br><br>
  <label for="email">email</label>
  <input type="email" name="email" placeholder="email" required><br><br>
  <label for="password">password</label>
  <input type="password" name="password" placeholder="password" required><br><br>
  <button type="submit" name="daftar">daftar</button>
</form>
