<?php
    try {
        $database = realpath(__DIR__ . '/../database/data.db'); // Correct absolute path to the database
        $db = new PDO("sqlite:" . $database);
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

?>