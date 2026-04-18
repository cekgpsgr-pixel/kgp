<?php
session_start();
// Set the timeout duration (in seconds)
$timeoutDuration = 1200; // 10 minutes

// Check if the session has been set
if (isset($_SESSION['last_activity'])) {
    // Calculate the time elapsed since the last activity
    $timeElapsed = time() - $_SESSION['last_activity'];

    // If the elapsed time is greater than the timeout duration, destroy the session
    if ($timeElapsed > $timeoutDuration) {
        session_unset();     // Unset session variables
        session_destroy();   // Destroy the session
        header("Location: ../index.php?message=Session expired, please log in again."); // Redirect to login
        exit();
    }
}

// Update the last activity timestamp
$_SESSION['last_activity'] = time();

if (!isset($_SESSION['OfficialMobileNumber']) || $_SESSION['OfficialMobileNumber'] == '')
{
session_destroy();
header("Location:../index.php");
}
