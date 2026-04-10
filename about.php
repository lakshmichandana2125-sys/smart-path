<?php
// ===============================================
// FILE: about.php (Static about page)
// ===============================================
require_once 'config/database.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>About LearnSmart</title>

<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body { font-family: 'Segoe UI', system-ui; background: #F9FBF9; }

:root {
  --dark-green: #0F2B14;
  --accent-green: #2A6E3A;
}

.navbar {
  background-color: #0F2B14;
  padding: 18px 32px;
  display: flex;
  justify-content: space-between;
  flex-wrap: wrap;
}

.navbar h2 { color: white; }

.nav-links a {
  color: #E6F0E8;
  text-decoration: none;
  margin-left: 28px;
}

.container {
  max-width: 1100px;
  margin: 60px auto;
  padding: 0 24px;
}

h1 {
  color: var(--dark-green);
  font-size: 2.6rem;
  margin-bottom: 24px;
}

.about-grid {
  display: flex;
  gap: 40px;
  flex-wrap: wrap;
  margin-top: 40px;
}

.about-text {
  flex: 2;
  line-height: 1.6;
}

.footer {
  background: var(--dark-green);
  color: #CCDDCC;
  text-align: center;
  padding: 28px;
  margin-top: 60px;
}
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
  <h1>About LearnSmart</h1>

  <div class="about-grid">
    <div class="about-text">
      <p>
        LearnSmart is an AI-powered personalized learning platform designed to help students learn smarter, not harder.
      </p>

      <br>

      <p>
        Our system adapts to each student's learning style, tracks progress, and provides intelligent recommendations
        to improve performance in subjects like programming, mathematics, and data science.
      </p>

      <br>

      <p>
        With features like quizzes, notes, assignments, and progress tracking, LearnSmart ensures a complete learning experience.
      </p>
    </div>
  </div>
</div>

<div class="footer">
  <p>© 2026 LearnSmart — Empowering Smart Learning</p>
</div>

</body>
</html>