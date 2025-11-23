<?php
session_start();
include("../database-connection.php");

$data = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $userId = 0;
  if (isset($_POST['employeeId']) && $_POST['employeeId'] !== '') {
    $userId = (int) $_POST['employeeId'];
  } else if (isset($_SESSION['id'])) {
    $userId = (int) $_SESSION['id'];
  }

  $currentPassword = $_POST['currentPassword'] ?? '';
  $newPassword = $_POST['newPassword'] ?? '';

  if ($userId <= 0) {
    $data['status'] = "error";
    $data['message'] = "Not authenticated.";
  } else if ($currentPassword === '' || $newPassword === '') {
    $data['status'] = "error";
    $data['message'] = "All fields are required.";
  } else if (strlen($newPassword) < 8) {
    $data['status'] = "error";
    $data['message'] = "New password must be at least 8 characters.";
  } else {
    $get_user_query = "SELECT id, password FROM users_accounts WHERE id = '$userId' LIMIT 1";
    $get_user_result = mysqli_query($con, $get_user_query);

    if ($get_user_result && mysqli_num_rows($get_user_result) > 0) {
      $user = mysqli_fetch_assoc($get_user_result);
      $stored = $user['password'] ?? '';

      $decoded = base64_decode($stored, true);
      $storedPlain = ($decoded !== false && $decoded !== '') ? $decoded : $stored;

      if (!hash_equals((string) $storedPlain, (string) $currentPassword)) {
        $data['status'] = "error";
        $data['message'] = "Current password is incorrect.";
      } else {
        $newEncoded = base64_encode($newPassword);
        $newEncodedEsc = mysqli_real_escape_string($con, $newEncoded);

        $update_query = "UPDATE users_accounts SET password = '$newEncodedEsc' WHERE id = '$userId' LIMIT 1";
        $update_result = mysqli_query($con, $update_query);

        if ($update_result) {
          $data['status'] = "success";
          $data['message'] = "Password updated successfully.";
        } else {
          $data['status'] = "error";
          $data['message'] = "Database error: " . mysqli_error($con);
        }
      }
    } else {
      $data['status'] = "error";
      $data['message'] = "Account not found.";
    }
  }
}

echo json_encode($data);
