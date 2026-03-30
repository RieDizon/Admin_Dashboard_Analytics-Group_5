<?php
$pageTitle = "Dashboard";
$pageHeading = "Dashboard";
$activePage = "dashboard";
$includeChartJs = true;
require_once(__DIR__ . "/_layout_start.php");
?>

<div class="card-box">
  <canvas id="myChart" aria-label="System analytics" role="img"></canvas>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
  var ctx = document.getElementById("myChart");
  if (!ctx || !window.Chart) return;

  new Chart(ctx, {
    type: "bar",
    data: {
      labels: ["Students", "Courses", "Payments", "Attendance"],
      datasets: [{
        label: "System Analytics",
        data: [120, 50, 80, 100],
        borderWidth: 1,
        backgroundColor: "rgba(31,111,235,0.6)",
        borderColor: "rgba(31,111,235,1)"
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: { display: true }
      }
    }
  });
});
</script>

<?php require_once(__DIR__ . "/_layout_end.php"); ?>
