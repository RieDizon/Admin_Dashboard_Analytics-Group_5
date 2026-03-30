<?php
include(__DIR__ . "/../config/database.php");

$pageTitle = "Send Alert";
$pageHeading = "Alerts";
$activePage = "alerts";
require_once(__DIR__ . "/../dashboard/_layout_start.php");

$status = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $message = "Low attendance detected";
    $stmt = mysqli_prepare($conn, "INSERT INTO notifications (message) VALUES (?)");
    mysqli_stmt_bind_param($stmt, "s", $message);
    mysqli_stmt_execute($stmt);
    $status = "Alert sent successfully.";
}
?>

<div class="card-box">
  <h3>Send Attendance Alert</h3>
  <p class="muted">This will notify administrators about low attendance.</p>

  <?php if ($status !== "") { ?>
    <div class="flash success" role="status"><?php echo htmlspecialchars($status); ?></div>
  <?php } ?>

  <form method="POST">
    <button type="submit">Send Alert</button>
  </form>
</div>

<?php require_once(__DIR__ . "/../dashboard/_layout_end.php"); ?>
