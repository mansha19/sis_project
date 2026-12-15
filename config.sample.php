<?php
// ============================================================
//  SAMPLE CONFIG (safe to share on GitHub).
//  To run the project: copy this file, name the copy config.php,
//  and put your real database details in it. NEVER upload the
//  real config.php to GitHub.
// ============================================================
$servername = "your-mysql-host";       // e.g. sql301.infinityfree.com
$username   = "your-db-username";
$password   = "your-db-password";
$dbname     = "your-db-name";
// ============================================================

mysqli_report(MYSQLI_REPORT_OFF);
$conn = mysqli_connect($servername, $username, $password, $dbname);
if ($conn === false) {
    die("Could not connect to the database. Please check config.php");
}
mysqli_set_charset($conn, "utf8mb4");
