<?php

$database = realpath(__DIR__ . '/../database/data.db'); // Correct absolute path to the database
$conn = new PDO("sqlite:" . $database);

// Set error mode to exception for better error handling
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
?>