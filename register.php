<?php
// ===============================================
// FILE: register.php
// ===============================================
require_once 'config/database.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validation
    if ($password !== $confirm_password) {
        $error = 'Passwords do not match';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters';
    } else {
        // Check if email exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $error = 'Email already registered';
        } else {
            // Insert user
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (fullname, email, password) VALUES (?, ?, ?)");

            if ($stmt->execute([$fullname, $email, $hashed_password])) {
                $user_id = $pdo->lastInsertId();

                // Insert progress
                $stmt2 = $pdo->prepare("INSERT INTO user_progress (user_id, overall_progress) VALUES (?, 0)");
                $stmt2->execute([$user_id]);

                $success = 'Account created successfully! You can now login.';
            } else {
                $error = 'Registration failed. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register | LearnSmart</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Segoe UI', system-ui; background: #F9FBF9; }
    :root { --dark-green: #0F2B14; --accent-green: #2A6E3A; }

    .navbar {
      background-color: #0F2B14;
      padding: 18px 32px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
    }

    .navbar h2 { color: white; }

    .nav-links a {
      color: #E6F0E8;
      text-decoration: none;
      margin-left: 28px;
    }

    .container {
      max-width: 550px;
      margin: 50px auto;
      background: white;
      padding: 40px;
      border-radius: 32px;
      box-shadow: 0 12px 28px rgba(0,0,0,0.05);
    }

    h2 { color: var(--dark-green); margin-bottom: 8px; }

    .input-group { margin-bottom: 20px; }

    label {
      font-weight: 600;
      display: block;
      margin-bottom: 8px;
      color: #1A3A24;
    }

    input {
      width: 100%;
      padding: 12px 16px;
      border-radius: 28px;
      border: 1px solid #CBD5C0;
      font-size: 1rem;
    }

    .btn {
      background: var(--dark-green);
      color: white;
      width: 100%;
      padding: 14px;
      border-radius: 40px;
      font-weight: bold;
      border: none;
      cursor: pointer;
      font-size: 1rem;
    }

    .btn:hover { background: var(--accent-green); }

    .error {
      background: #FEE2E2;
      color: #B91C1C;
      padding: 12px;
      border-radius: 28px;
      margin-bottom: 20px;
      text-align: center;
    }

    .success {
      background: #D1FAE5;
      color: #065F46;
      padding: 12px;
      border-radius: 28px;
      margin-bottom: 20px;
      text-align: center;
    }

    .footer {
      background: var(--dark-green);
      color: #CCDDCC;
      text-align: center;
      padding: 24px;
      margin-top: 50px;
    }

    a { color: var(--accent-green); }
  </style>
</head>
<body>

<div class="navbar">
  <h2>LearnSmart</h2>
  <div class="nav-links">
    <a href="index.php">Home</a>
    <a href="about.php">About</a>
    <a href="services.php">Services</a>
    <a href="contact.php">Contact</a>
    <a href="login.php">Login</a>
    <a href="register.php">Register</a>
  </div>
</div>

<div class="container">
  <h2>Create Account</h2>
  <p style="margin-bottom: 32px;">Start your personalized learning experience today</p>

  <?php if($error): ?>
    <div class="error"><?php echo htmlspecialchars($error); ?></div>
  <?php endif; ?>

  <?php if($success): ?>
    <div class="success">
      <?php echo htmlspecialchars($success); ?>
      <a href="login.php"> Login now</a>
    </div>
  <?php endif; ?>

  <form method="POST">
    <div class="input-group">
      <label>Full Name</label>
      <input type="text" name="fullname" placeholder="John Doe" required>
    </div>

    <div class="input-group">
      <label>Email Address</label>
      <input type="email" name="email" placeholder="hello@learnsmart.com" required>
    </div>

    <div class="input-group">
      <label>Password</label>
      <input type="password" name="password" placeholder="Create a strong password" required>
    </div>

    <div class="input-group">
      <label>Confirm Password</label>
      <input type="password" name="confirm_password" placeholder="Confirm password" required>
    </div>

    <button type="submit" class="btn">Register & Get Started</button>

    <p style="text-align: center; margin-top: 24px;">
      Already have an account? <a href="login.php">Sign in</a>
    </p>
  </form>
</div>

<div class="footer">
  <p>© 2026 LearnSmart — Join the smart learning revolution</p>
</div>

</body>
</html>