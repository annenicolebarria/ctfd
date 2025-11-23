<?php
session_start();

include("../database-connection.php");

$data = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $employeeId = $_POST['employeeId'];

  $get_employee_query = "SELECT * FROM sti_employees WHERE id = '$employeeId' LIMIT 1";
  $get_employee_result = mysqli_query($con, $get_employee_query);

  if ($get_employee_result && mysqli_num_rows($get_employee_result) > 0) {
    $update_status_query = "UPDATE  sti_employees  SET  updated_at = NOW(), status ='is_active' WHERE id = '$employeeId'";
    $update_status_result = mysqli_query($con, $update_status_query);

    if ($update_status_result) {
      $data['status'] = "success";
      $data['message'] = "Employee restored successfully.";
    } else {
      $data['status'] = "error";
      $data['message'] = "Failed to restore employee. Please try again later.";
    }
  } else {
    $data['status'] = "error";
    $data['message'] = "No employee found";
  }
}

echo json_encode($data);
?>