<?php

$database = realpath(__DIR__ . '/../database/data.db');
$conn = new PDO("sqlite:" . $database);

$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
?>