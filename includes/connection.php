<?php

// Include database constants (DB_SERVER, DB_USER, DB_PASS, DB_NAME)
require("constants.php");

try {
    // ------------------------------------
    // 1. Create DSN (Data Source Name)
    // ------------------------------------
    // DSN tells PDO:
    // - which database driver to use (mysql)
    // - database server (host)
    // - database name
    $dsn = "mysql:host=" . DB_SERVER . ";dbname=" . DB_NAME;

    // ------------------------------------
    // 2. Create a PDO database connection
    // ------------------------------------
    // PDO object is created using:
    // DSN, database username, and password
    $connection = new PDO($dsn, DB_USER, DB_PASS);

    // ------------------------------------
    // 3. Enable PDO Exception Error Mode
    // ------------------------------------
    // This makes PDO throw exceptions when an error occurs
    $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // ------------------------------------
    // 4. Set Default Fetch Mode
    // ------------------------------------
    // Fetch results as associative arrays
    // Example: $row['username'] instead of $row[0]
    $connection->setAttribute(
        PDO::ATTR_DEFAULT_FETCH_MODE,
        PDO::FETCH_ASSOC
    );

    // ------------------------------------
    // 5. Set Character Encoding
    // ------------------------------------
    // Ensures proper handling of UTF-8 characters
    $connection->exec("SET NAMES utf8");

} catch(PDOException $e) {
    // ------------------------------------
    // 6. Handle Connection Errors
    // ------------------------------------
    // Stop script execution and display error details
    // (Helpful during development)
    die(
        "Database connection failed: " .
        $e->getMessage() .
        " (Server: " . DB_SERVER .
        ", User: " . DB_USER .
        ", DB: " . DB_NAME . ")"
    );
}

?>
