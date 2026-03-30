<?php
$pageTitle = "Performance";
$pageHeading = "Performance";
$activePage = "performance";
$includeChartJs = true;
require_once(__DIR__ . "/_layout_start.php");
?>

<div class="card-box">
  <h3>Student Performance</h3>
  <canvas id="perf" aria-label="Performance chart" role="img"></canvas>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
  var ctx = document.getElementById("perf");
  if (!ctx || !window.Chart) return;

  new Chart(ctx, {
    type: "line",
    data: {
      labels: ["Jan", "Feb", "Mar", "Apr", "May"],
      datasets: [{
        label: "Student Performance",
        data: [65, 70, 75, 80, 85],
        borderWidth: 2,
        borderColor: "rgba(31,111,235,1)",
        backgroundColor: "rgba(31,111,235,0.15)",
        fill: true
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
