<?php
session_start();

include("../database-connection.php");

$data = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $employeeId = isset($_POST['employeeId']) ? (int) $_POST['employeeId'] : 0;

  $fName = mysqli_real_escape_string($con, $_POST['fName']);
  $lName = mysqli_real_escape_string($con, $_POST['lName']);
  $email = mysqli_real_escape_string($con, $_POST['email']);
  $username = mysqli_real_escape_string($con, $_POST['username']);
  $position = mysqli_real_escape_string($con, $_POST['position']);
  $password = mysqli_real_escape_string($con, $_POST['password']);

  if ($employeeId <= 0) {
    $data['status'] = "error";
    $data['message'] = "Invalid employee id.";
  } else if (empty($fName) || empty($lName) || empty($email) || empty($username) || empty($position)) {
    $data['status'] = "error";
    $data['message'] = "All fields except password are required.";
  } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $data['status'] = "error";
    $data['message'] = "Invalid email format";
  } else {
    $check_email_query = "SELECT id FROM sti_employees WHERE email = '$email' AND id <> $employeeId LIMIT 1";
    $check_email_result = mysqli_query($con, $check_email_query);

    if ($check_email_result && mysqli_num_rows($check_email_result) > 0) {
      $data['status'] = "error";
      $data['message'] = "Email already in use";
    } else {
      $set = "
        f_name = '$fName',
        l_name = '$lName',
        email = '$email',
        username = '$username',
        position = '$position',
        updated_at = NOW()
      ";

      if ($password !== '') {
        $hash = mysqli_real_escape_string($con, password_hash($password, PASSWORD_DEFAULT));
        $set .= ", password='$hash'";
      }

      $update_employee_query = "UPDATE sti_employees SET $set WHERE id=$employeeId LIMIT 1";
      $update_employee_result = mysqli_query($con, $update_employee_query);

      if ($update_employee_result) {
        $data['status'] = "success";
        $data['message'] = "Employee information updated successfully.";
      } else {
        $data['status'] = "error";
        $data['message'] = "Failed to update employee information. Please try again later.";
      }
    }
  }
}

echo json_encode($data);
?>