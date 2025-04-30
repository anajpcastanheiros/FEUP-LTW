<?php

$database = 'data.db'; // SQLite database file
$conn = new PDO("sqlite:" . $database); // Establish connection

// Set error mode to exception for better error handling
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
?>
