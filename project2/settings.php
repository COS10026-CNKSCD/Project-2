<?php
    // Database connection settings
    $host = "localhost";
    $user = "root";
    $pwd = "";
    $sql_db = "cgroup_project2";

    $conn = @mysqli_connect($host, $user, $pwd, $sql_db);
    if (!$conn) {
        die("Database connection failed: " . mysqli_connect_error());
    }
    mysqli_set_charset($conn, "utf8mb4");
?>