<?php
require_once(__DIR__ . "/../auth/require_login.php");
include(__DIR__ . "/../config/database.php");

$sql = "SELECT id, name, course FROM students";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Students Export</title>
<style>
body{
  font-family: "Segoe UI", sans-serif;
  margin: 30px;
  color: #1f2430;
}
h1{
  font-size: 22px;
  margin-bottom: 12px;
}
p{
  margin: 0 0 16px 0;
  color: #667085;
}
table{
  width: 100%;
  border-collapse: collapse;
  font-size: 14px;
}
th, td{
  text-align: left;
  padding: 8px 10px;
  border-bottom: 1px solid #e4e7ec;
}
th{
  background: #f7f8fb;
}
@media print{
  body{
    margin: 0;
  }
  .no-print{
    display: none;
  }
}
</style>
</head>
<body>
  <h1>Students Export</h1>
  <p class="no-print">Use your browser print dialog and choose "Save as PDF".</p>

  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Course</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
          <td><?php echo (int) $row["id"]; ?></td>
          <td><?php echo htmlspecialchars($row["name"]); ?></td>
          <td><?php echo htmlspecialchars($row["course"]); ?></td>
        </tr>
      <?php } ?>
    </tbody>
  </table>

  <script>
  window.addEventListener("load", function () {
    window.print();
  });

  function redirectToDashboard() {
    if (redirectToDashboard.done) return;
    redirectToDashboard.done = true;
    window.location.href = "../dashboard/dashboard.php";
  }

  window.addEventListener("afterprint", redirectToDashboard);

  if (window.matchMedia) {
    var mediaQuery = window.matchMedia("print");
    if (mediaQuery && mediaQuery.addEventListener) {
      mediaQuery.addEventListener("change", function (event) {
        if (!event.matches) {
          redirectToDashboard();
        }
      });
    }
  }
  </script>
</body>
</html>
