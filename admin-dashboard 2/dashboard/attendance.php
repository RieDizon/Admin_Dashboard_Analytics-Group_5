<?php
include(__DIR__ . "/../config/database.php");

$sql = "SELECT COUNT(*) as present FROM attendance WHERE status='Present'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
$present = $row ? (int) $row["present"] : 0;

$pageTitle = "Attendance";
$pageHeading = "Attendance";
$activePage = "attendance";
require_once(__DIR__ . "/_layout_start.php");
?>

<div class="card-box">
  <h3>Total Present Today</h3>
  <p class="metric"><?php echo $present; ?></p>
</div>

<?php require_once(__DIR__ . "/_layout_end.php"); ?>
