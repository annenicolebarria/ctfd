<?php
session_start();
session_unset();
session_destroy();

// stay consistent — redirect to index.php instead of index.html
header("Location: index.php");
exit;
?>