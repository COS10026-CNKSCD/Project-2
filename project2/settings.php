<?php
/* TEMPORARY settings for testing on my own machine.
   Member 2 will provide the real settings.php for the group. */
$conn = mysqli_connect("localhost", "root", "", "cgroup_db");

if (!$conn) {
    die("Database connection failed.");
}

mysqli_set_charset($conn, "utf8mb4");
