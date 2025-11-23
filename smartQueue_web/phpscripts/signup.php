<?php
session_start();

include("database-connection.php");

$data = [];


if ($_SERVER['REQUEST_METHOD'] == "POST") {
  $fName = mysqli_real_escape_string($con, $_POST['fName']);
  $lName = mysqli_real_escape_string($con, $_POST['lName']);
  $email = mysqli_real_escape_string($con, $_POST['email']);
  $password = mysqli_real_escape_string($con, $_POST['password']);

  if (
    empty($fName) || empty($lName) || empty($email) || empty($password)
  ) {
    $data['status'] = "error";
    $data['message'] = "All fields are required";
  } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $data['status'] = "error";
    $data['message'] = "Invalid email format";
  } else {
    $check_email_query = "SELECT email FROM users_accounts WHERE email = '$email'";
    $check_email_result = mysqli_query($con, $check_email_query);

    if (mysqli_num_rows($check_email_result) > 0) {
      $data['status'] = "error";
      $data['message'] = "Email already in use";
    } else {
      $userId = rand(10000000, 99999999);
      $encodedPassword = base64_encode($password);

      $create_acc_query = "INSERT INTO users_accounts (id, f_name, l_name, email, password, datetime_created) VALUES ('$userId','$fName', '$lName', '$email', '$encodedPassword', NOW())";
      $create_acc_result = mysqli_query($con, $create_acc_query);

      if ($create_acc_result) {
        $data['status'] = "success";
        $data['message'] = "Account created successfully!";
      } else {
        $data['status'] = "error";
        $data['message'] = "Failed to create account. Please try again later.";
      }
    }
  }
}

echo json_encode($data);
