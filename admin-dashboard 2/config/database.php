
<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "admin_system2";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = mysqli_connect($host, $user, $pass, $db);
    mysqli_set_charset($conn, "utf8mb4");
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    echo "Database connection error. Please try again later.";
    exit();
}
?>
