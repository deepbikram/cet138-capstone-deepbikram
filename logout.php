<?php
session_start();
$_SESSION = [];     // Empty the session data
session_destroy();  // Delete the session on the server
header('Location: index.php');
exit;
