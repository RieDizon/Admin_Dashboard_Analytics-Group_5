<?php
include(__DIR__ . "/../config/database.php");

$error = "";

if (isset($_POST["register"])) {
    $username = trim($_POST["username"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($username === "" || $email === "" || $password === "") {
        $error = "All fields are required.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    } else {
        $check = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ? LIMIT 1");
        mysqli_stmt_bind_param($check, "s", $email);
        mysqli_stmt_execute($check);
        $checkResult = mysqli_stmt_get_result($check);
        $existing = mysqli_fetch_assoc($checkResult);

        if ($existing) {
            $error = "That email is already registered.";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($conn, "INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "sss", $username, $email, $hashed);
            mysqli_stmt_execute($stmt);

            header("Location: login.php?success=1");
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register</title>

<link rel="stylesheet" href="../assets/style.css">

</head>

<body>

<div class="auth-container">

<div class="auth-box">

<h2>Create Account</h2>

<?php if ($error !== "") { ?>
  <div class="flash error" role="alert"><?php echo htmlspecialchars($error); ?></div>
<?php } ?>

<form method="POST">

<label class="field-label" for="username">Username</label>
<input id="username" type="text" name="username" placeholder="Your name" required autocomplete="username" value="<?php echo htmlspecialchars($username ?? ""); ?>">

<label class="field-label" for="email">Email</label>
<input id="email" type="email" name="email" placeholder="you@example.com" required autocomplete="email" value="<?php echo htmlspecialchars($email ?? ""); ?>">

<label class="field-label" for="password">Password</label>
<input id="password" type="password" name="password" placeholder="At least 6 characters" required autocomplete="new-password">

<button type="submit" name="register">Register</button>

</form>
<div class="form-footer">

<p>Already have an account?</p>

<a href="login.php" class="link-btn">Login</a>

</div>
</div>

</div>

</body>
</html>
