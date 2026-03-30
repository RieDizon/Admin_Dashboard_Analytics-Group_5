<?php
include(__DIR__ . "/../config/database.php");
session_start();

$error = "";
$success = "";

if (isset($_GET["success"])) {
    $success = "Account created. You can log in now.";
}

if (isset($_POST["login"])) {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($email === "" || $password === "") {
        $error = "Email and password are required.";
    } else {
        $stmt = mysqli_prepare($conn, "SELECT username, password FROM users WHERE email = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);

        if ($user && password_verify($password, $user["password"])) {
            session_regenerate_id(true);
            $_SESSION["user"] = $user["username"];
            header("Location: ../dashboard/dashboard.php");
            exit();
        } else {
            $error = "Invalid email or password.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>

<link rel="stylesheet" href="../assets/style.css">

</head>

<body>

<div class="auth-container">

<div class="auth-box">

<h2>Admin Login</h2>

<?php if ($success !== "") { ?>
  <div class="flash success" role="status"><?php echo htmlspecialchars($success); ?></div>
<?php } ?>
<?php if ($error !== "") { ?>
  <div class="flash error" role="alert"><?php echo htmlspecialchars($error); ?></div>
<?php } ?>

<form method="POST">

<label class="field-label" for="email">Email</label>
<input id="email" type="email" name="email" placeholder="you@example.com" required autocomplete="email" value="<?php echo htmlspecialchars($email ?? ""); ?>">

<label class="field-label" for="password">Password</label>
<input id="password" type="password" name="password" placeholder="Your password" required autocomplete="current-password">

<button type="submit" name="login">Login</button>

</form>

<div class="form-footer">

<p>Don't have an account?</p>

<a href="register.php" class="link-btn">Register Here</a>

</div>

</div>

</div>

</body>
</html>
