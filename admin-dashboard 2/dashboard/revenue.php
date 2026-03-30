<?php
include(__DIR__ . "/../config/database.php");

$sql = "SELECT SUM(amount) as revenue FROM payments";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
$revenue = $row && $row["revenue"] !== null ? number_format((float) $row["revenue"], 2) : "0.00";

$pageTitle = "Revenue";
$pageHeading = "Revenue";
$activePage = "revenue";
require_once(__DIR__ . "/_layout_start.php");
?>

<div class="card-box">
  <h3>Total Revenue</h3>
  <p class="metric">$<?php echo $revenue; ?></p>
</div>

<?php require_once(__DIR__ . "/_layout_end.php"); ?>
