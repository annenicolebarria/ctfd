<?php
session_start();
include '../db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = isset($_POST['name']) ? $_POST['name'] : '';
  $username = $_POST['username'];
  $password = $_POST['password'];
  $confirm = $_POST['confirm_password'];

  if ($password !== $confirm) {
    $_SESSION['message'] = 'Passwords do not match.';
    header('Location: signup.php');
    exit();
  }

  $check = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
  if (mysqli_num_rows($check) > 0) {
    $_SESSION['message'] = 'Username already taken.';
    header('Location: signup.php');
    exit();
  }

  $hashed = md5($password);
  $insert = mysqli_query($conn, "INSERT INTO users (name, username, password) VALUES ('$name', '$username', '$hashed')");

  if ($insert) {
    $_SESSION['register_success'] = true;
    header('Location: signup.php');
    exit();
  } else {
    $_SESSION['message'] = 'Something went wrong.';
    header('Location: signup.php');
    exit();
  }
}
?>
