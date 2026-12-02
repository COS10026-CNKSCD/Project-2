<?php
    // Database connection settings
    $host = "localhost";
    $user = "root";
    $pwd = "";
    $sql_db = "cgroup_project2";

    // Configure MySQLi error reporting
    mysqli_report(MYSQLI_REPORT_OFF);

    $conn = @mysqli_connect($host, $user, $pwd, $sql_db);

    // Check database connection
    if (!$conn) {
        die("Database connection failed!");
    }

    // Set character encoding
    if (!mysqli_set_charset($conn, "utf8mb4")) {
        mysqli_close($conn);
        die("Unable to set database character encoding.");
    }
?>
