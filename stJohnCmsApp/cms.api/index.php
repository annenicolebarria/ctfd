<?php
// API Directory - This file should not be accessed directly
header('Content-Type: application/json');
http_response_code(403);
echo json_encode([
    'status' => 'error',
    'message' => 'Direct access to API directory is not allowed. Please use the proper frontend pages.'
]);
exit;
?>

