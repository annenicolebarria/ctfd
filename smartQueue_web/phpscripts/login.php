<?php
session_start();
include("database-connection.php");

$data = [];

if ($_SERVER['REQUEST_METHOD'] === "POST") {
  $userEmail = mysqli_real_escape_string($con, $_POST['userEmail']);
  $userPassword = $_POST['userPassword'];

  // Validate required fields
  if (empty($userEmail) || empty($userPassword)) {
    $data['status'] = "error";
    $data['message'] = "Email and password are required.";
    echo json_encode($data);
    exit;
  }

  $query = "SELECT * FROM users_accounts WHERE email = '$userEmail' LIMIT 1";
  $result = mysqli_query($con, $query);

  if ($result && mysqli_num_rows($result) > 0) {
    $userData = mysqli_fetch_assoc($result);
    $userId = $userData['id'];

    // Verify password
    if (base64_encode($userPassword) === $userData['password']) {
      $_SESSION['email'] = $userData['email'];
      $_SESSION['id'] = $userData['id'];
      $data['status'] = "success";
      $data['message'] = "Login Successfully!";
    } else {
      $data['status'] = "error";
      $data['message'] = "Incorrect password. Please try again.";
    }
  } else {
    $data['status'] = "error";
    $data['message'] = "Account not found.";
  }
} else {
  $data['status'] = "error";
  $data['message'] = "Invalid request method. Please try again.";
}

echo json_encode($data);
