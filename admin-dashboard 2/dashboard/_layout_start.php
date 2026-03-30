<?php
require_once(__DIR__ . "/../auth/require_login.php");

$pageTitle = $pageTitle ?? "Admin Dashboard";
$pageHeading = $pageHeading ?? $pageTitle;
$activePage = $activePage ?? "dashboard";
$includeChartJs = $includeChartJs ?? false;
$username = htmlspecialchars($_SESSION["user"] ?? "Admin");
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo htmlspecialchars($pageTitle); ?></title>
<link rel="stylesheet" href="../assets/style.css">
<?php if ($includeChartJs) { ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<?php } ?>
</head>

<body class="dashboard-page">

<div class="header-bar">
  <button class="menu-btn" type="button" onclick="toggleMenu()" aria-label="Toggle menu">Menu</button>
  <div class="header-title">
    <h2><?php echo htmlspecialchars($pageHeading); ?></h2>
    <span class="welcome-text">Welcome, <?php echo $username; ?></span>
  </div>
  <button class="toggle-mode" type="button" onclick="toggleMode()" aria-label="Toggle theme" aria-pressed="false">Theme</button>
</div>

<?php include(__DIR__ . "/_sidebar.php"); ?>

<main class="content">
