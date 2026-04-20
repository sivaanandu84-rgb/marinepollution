<?php
// logout.php - Alternative working version
session_start();
session_destroy();
header("Location: index.php");
exit();
?>