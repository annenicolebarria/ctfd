<?php

function check_login($con)
{
  if (isset($_SESSION['email']) || isset($_SESSION['id'])) {
    $id = $_SESSION['id'];
    $email = $_SESSION['email'];

    $query = "SELECT * FROM users_accounts WHERE id = '$id' OR email = '$email' LIMIT 1";
    $result = mysqli_query($con, $query);

    if ($result && mysqli_num_rows($result) > 0) {
      $user_data = mysqli_fetch_assoc($result);
      return $user_data;
    }

  }

  header("Location: ./");
  die;
}
