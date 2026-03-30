<?php
$activePage = $activePage ?? "dashboard";

$links = [
    ["dashboard.php", "Dashboard", "dashboard"],
    ["enrollment.php", "Enrollment", "enrollment"],
    ["revenue.php", "Revenue", "revenue"],
    ["attendance.php", "Attendance", "attendance"],
    ["performance.php", "Performance", "performance"],
    ["../exports/export_excel.php", "Export Students", "export"],
    ["../exports/export_pdf.php", "Export PDF", "export_pdf"],
];
?>

<div class="sidebar">
  <h3>Admin Panel</h3>

  <?php foreach ($links as $link) {
      $isActive = $activePage === $link[2];
      $className = $isActive ? "active" : "";
      $ariaCurrent = $isActive ? "aria-current=\"page\"" : "";
  ?>
    <a class="<?php echo $className; ?>" <?php echo $ariaCurrent; ?> href="<?php echo $link[0]; ?>"><?php echo $link[1]; ?></a>
  <?php } ?>

  <a href="../auth/logout.php">Logout</a>
</div>
