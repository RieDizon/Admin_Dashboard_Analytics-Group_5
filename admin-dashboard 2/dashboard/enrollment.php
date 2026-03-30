<?php
include(__DIR__ . "/../config/database.php");

$sql = "SELECT COUNT(*) as total FROM students";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
$total = $row ? (int) $row["total"] : 0;

$pageTitle = "Enrollment";
$pageHeading = "Enrollment";
$activePage = "enrollment";
require_once(__DIR__ . "/_layout_start.php");
?>

<div class="card-box">
  <h3>Total Students</h3>
  <p class="metric"><?php echo $total; ?></p>
</div>

<?php require_once(__DIR__ . "/_layout_end.php"); ?>
