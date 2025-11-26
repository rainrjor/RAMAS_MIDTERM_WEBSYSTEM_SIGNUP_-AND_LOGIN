<?php
$hostname = 'localhost';
$username = 'root';
$password = '';
$dbname = 'healthcheck';
$conn = new mysqli($hostname, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
<?php
session_start();
include 'config.php'; //  database connection
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    if ($email == '' || $password == '') {
        $error = "Please enter both email and password.";
    } else {
        // Check if user exists
        $stmt = $conn->prepare("SELECT user_id, passwords, user_role, first_name FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            
            if ($password === $user['passwords']) {
                // Store session variables
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['user_role'] = $user['user_role'];
                $_SESSION['first_name'] = $user['first_name'];
                // Redirect based on role
                switch ($user['user_role']) {
                    case 'R1':
                        header("Location: Home.php");
                        break;
                    case 'R2':
                        header("Location: DoctorMain.html");
                        break;
                    case 'R3':
                        header("Location: admin_dashboard.php");
                        break;
                }
                exit;
            } else {
                $error = "Invalid password.";
            }
        } else {
            $error = "Email not found.";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login Page</title>
<link rel="stylesheet" href="LoginStyle.css">
</head>
<body>
<div class="left">
  <div class="login-box">
    <h2>Welcome to HealthCheck</h2>
    <form method="POST">
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <div class="options">
        <label class="remember-me">
          <input type="checkbox"> Remember me
        </label>
        <a href="#">Forgot Password?</a>
      </div>
      <button type="submit" class="login-btn">LOGIN</button>
      <?php if($error != ''): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
      <?php endif; ?>
    </form>
    <div class="social-login">
      <div class="divider"><span>Or</span></div>
    </div>
    <button type="button" class="signup-btn" onclick="window.location.href='signup.php'">🌐 SIGN UP</button>
  </div>
</div>
<div class="right"></div>
</body>
</html>