<?php
session_start();        // Start session

session_unset();        // Remove session variables
session_destroy();      // Destroy session

header("Location: login.php");   // Redirect to login
exit();
