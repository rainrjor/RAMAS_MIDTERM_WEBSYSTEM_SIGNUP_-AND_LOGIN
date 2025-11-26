<?php
session_start();
include 'config.php'; // your database connection

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = trim($_POST['first_name']);
    $lastName = trim($_POST['last_name']);
    $birthdate = trim($_POST['birthdate']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = trim($_POST['password']);
    
    // Validate required fields
    if (empty($firstName) || empty($lastName) || empty($birthdate) || empty($email) || empty($phone) || empty($password)) {
        $error = "Please fill out all fields.";
    } 
    // Validate email format
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    }
    // Validate phone number (10-15 digits)
    elseif (!preg_match('/^[0-9]{10,15}$/', $phone)) {
        $error = "Please enter a valid phone number (10-15 digits).";
    }
    // Validate password length
    elseif (strlen($password) < 8) {
        $error = "Password must be at least 8 characters long.";
    }
    else {
        // Check if email already exists
        $checkStmt = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
        $checkStmt->bind_param("s", $email);
        $checkStmt->execute();
        $checkResult = $checkStmt->get_result();
        
        if ($checkResult->num_rows > 0) {
            $error = "Email already exists. Please use a different email.";
        } else {
            // Generate unique user_id
            $user_id = 'U' . time(); // e.g., U1732567890
            
            // Set default user role as R1 (regular user)
            $user_role = 'R1';
            
            // Insert into database (plain text password - for testing only)
            $stmt = $conn->prepare("INSERT INTO users (user_id, email, passwords, first_name, last_name, phone_number, user_role) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssssss", $user_id, $email, $password, $firstName, $lastName, $phone, $user_role);
            
            if ($stmt->execute()) {
                // Create session for the new user
                $_SESSION['user_id'] = $user_id;
                $_SESSION['user_role'] = $user_role;
                $_SESSION['first_name'] = $firstName;
                
                $success = "Account created successfully! Redirecting...";
                // Redirect after 1 second
                header("refresh:1;url=Home.php");
            } else {
                $error = "Error creating account. Please try again.";
            }
            $stmt->close();
        }
        $checkStmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Signup Page</title>
  <link rel="stylesheet" href="SignupStyle.css">
</head>

<body>

  <!-- Left: Signup form -->
  <div class="left">
    <div class="signup-box">
      <h2>Create your account</h2>
      <form method="POST">
        <input type="text" name="first_name" placeholder="First Name" required>
        <input type="text" name="last_name" placeholder="Last Name" required>
        <input type="text" name="birthdate" placeholder="Birthdate" onfocus="(this.type='date')" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="tel" name="phone" placeholder="Phone Number" required>
        <input type="password" name="password" placeholder="Password" required>

        <?php if($error != ''): ?>
          <p class="error" style="color: red; margin-top: 10px;"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>
        
        <?php if($success != ''): ?>
          <p class="success" style="color: green; margin-top: 10px;"><?= htmlspecialchars($success) ?></p>
        <?php endif; ?>

        <button type="submit" class="signup-btn">SIGN UP</button>
      </form>

      <div class="social-login">
        <p>Already have an account?</p>
      </div>

      <button type="button" class="login-btn" onclick="window.location.href='Login.php'">🔑 LOGIN</button>
    </div>
  </div>

  <!-- Right: Background image -->
  <div class="right">
    <!-- Decorative image or illustration -->
  </div>

</body>

</html>