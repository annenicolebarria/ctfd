<?php
session_start();

include("../database-connection.php");

$data = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $fName = mysqli_real_escape_string($con, $_POST['fName']);
  $lName = mysqli_real_escape_string($con, $_POST['lName']);
  $email = mysqli_real_escape_string($con, $_POST['email']);
  $username = mysqli_real_escape_string($con, $_POST['username']);
  $position = mysqli_real_escape_string($con, $_POST['position']);
  $password = mysqli_real_escape_string($con, $_POST['password']);

  if (empty($fName) || empty($lName) || empty($email) || empty($username) || empty($position) || empty($password)) {
    $data['status'] = "error";
    $data['message'] = "All fields are required.";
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
      $encodedPassword = password_hash($password, PASSWORD_DEFAULT);

      $add_employee_query = "INSERT INTO sti_employees
          (f_name, l_name, email, username, position, password, created_at, updated_at, status)
        VALUES
          ('$fName', '$lName', '$email', '$username', '$position', '$encodedPassword', NOW(), NOW(), 'is_active')";
      $add_employee_result = mysqli_query($con, $add_employee_query);

      if ($add_employee_result) {
        $data['status'] = "success";
        $data['message'] = "Employee added successfully.";
      } else {
        $data['status'] = "error";
        $data['message'] = "Failed to add employee. Please try again later.";
      }
    }

  }
}

echo json_encode($data);
?>