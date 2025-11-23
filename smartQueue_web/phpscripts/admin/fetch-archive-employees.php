<?php
session_start();

include("../database-connection.php");

$data = [];

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
  $fetch_employees_query = "SELECT * FROM sti_employees WHERE status = 'is_archived'";
  $fetch_employees_result = mysqli_query($con, $fetch_employees_query);

  if ($fetch_employees_result && mysqli_num_rows($fetch_employees_result) > 0) {
    while ($row = mysqli_fetch_assoc($fetch_employees_result)) {
      $data['employees'][] = $row;
    }
    $data['status'] = 'success';
  } else {
    $data['status'] = "error";
    $data['message'] = "No employees found";
  }
}

echo json_encode($data);
?>