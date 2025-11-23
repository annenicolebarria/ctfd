<?php
session_start();

include("../database-connection.php");

$data = [];

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
  $fetch_tickets_query = "SELECT * FROM tickets";
  $fetch_tickets_result = mysqli_query($con, $fetch_tickets_query);

  if ($fetch_tickets_result && mysqli_num_rows($fetch_tickets_result) > 0) {
    while ($row = mysqli_fetch_assoc($fetch_tickets_result)) {
      $data['tickets'][] = $row;
    }
    $data['status'] = 'success';
  } else {
    $data['status'] = "error";
    $data['message'] = "No tickets found";
  }
}

echo json_encode($data);
?>