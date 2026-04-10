<?php
// ===============================================
// FILE: dashboard.php
// ===============================================
require_once 'config/database.php';
session_start(); // IMPORTANT

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];

// Get user progress
$stmt = $pdo->prepare("SELECT * FROM user_progress WHERE user_id = ?");
$stmt->execute([$user_id]);
$progress = $stmt->fetch();

if (!$progress) {
    $progress = [
        'overall_progress' => 0,
        'python_progress' => 0,
        'math_progress' => 0,
        'data_science_progress' => 0
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard | LearnSmart</title>

<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body { font-family: 'Segoe UI', system-ui; background: #F4F8F2; color: #0A0F0C; }

:root {
  --dark-green: #0F2B14;
  --accent-green: #2A6E3A;
  --light-mint: #E6F0E8;
}

/* FIXED NAVBAR */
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

.dashboard-container {
  max-width: 1300px;
  margin: 40px auto;
  padding: 0 24px;
}

.welcome-card {
  background: white;
  border-radius: 32px;
  padding: 32px;
  margin-bottom: 32px;
  box-shadow: 0 8px 20px rgba(0,0,0,0.05);
  border-left: 10px solid var(--accent-green);
}

.progress-bar {
  background: #E0E8E0;
  border-radius: 20px;
  height: 12px;
  width: 100%;
  margin: 16px 0;
  overflow: hidden;
}

.progress-fill {
  background: var(--accent-green);
  width: <?php echo $progress['overall_progress']; ?>%;
  height: 100%;
  border-radius: 20px;
}

.modules-grid {
  display: flex;
  flex-wrap: wrap;
  gap: 24px;
  margin: 40px 0;
}

.module-card {
  background: white;
  border-radius: 28px;
  padding: 28px 24px;
  flex: 1;
  min-width: 200px;
  text-align: center;
  box-shadow: 0 6px 14px rgba(0,0,0,0.03);
  border: 1px solid #E2E8E2;
  transition: transform 0.2s;
}

.module-card:hover { transform: translateY(-4px); }

.module-card img {
  width: 60px;
  height: 60px;
  border-radius: 20px;
  margin-bottom: 16px;
  background: var(--light-mint);
  padding: 10px;
}

.module-card h3 {
  color: var(--dark-green);
  margin-bottom: 12px;
}

.module-btn {
  display: inline-block;
  background: var(--dark-green);
  color: white;
  padding: 10px 24px;
  border-radius: 40px;
  text-decoration: none;
  font-weight: 600;
  font-size: 0.9rem;
  margin-top: 16px;
}

.module-btn:hover { background: var(--accent-green); }

.footer {
  background: var(--dark-green);
  color: #CCDDCC;
  text-align: center;
  padding: 28px;
  margin-top: 50px;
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
    <a href="dashboard.php">Dashboard</a>
    <a href="logout.php">Logout</a>
  </div>
</div>

<div class="dashboard-container">

  <div class="welcome-card">
    <h2>Welcome back, <?php echo htmlspecialchars($user_name); ?></h2>
    <p>Your AI-powered learning dashboard shows you the path to mastery. Keep up the great momentum</p>

    <div class="progress-bar">
      <div class="progress-fill"></div>
    </div>

    <p>Overall progress: <?php echo $progress['overall_progress']; ?>% completed this month</p>
  </div>

  <h2 style="color: var(--dark-green); margin-bottom: 16px;">Learning Tools</h2>

  <div class="modules-grid">
    <div class="module-card">
      <img src="https://placehold.co/80x80/2A6E3A/white?text=Quiz">
      <h3>Interactive Quiz</h3>
      <p>Test your knowledge with AI-generated quizzes</p>
      <a href="quiz.php" class="module-btn">Take Quiz</a>
    </div>

    <div class="module-card">
      <img src="https://placehold.co/80x80/1A3A24/white?text=Notes">
      <h3>Smart Notes</h3>
      <p>Save and organize your learning notes</p>
      <a href="notes.php" class="module-btn">My Notes</a>
    </div>

    <div class="module-card">
      <img src="https://placehold.co/80x80/0F2B14/white?text=Tasks">
      <h3>Assignments</h3>
      <p>Track pending tasks and submissions</p>
      <a href="assignments.php" class="module-btn">View Tasks</a>
    </div>

    <div class="module-card">
      <img src="https://placehold.co/80x80/2A6E3A/white?text=Rank">
      <h3>Leaderboard</h3>
      <p>Compete with peers worldwide</p>
      <a href="leaderboard.php" class="module-btn">See Rankings</a>
    </div>

    <div class="module-card">
      <img src="https://placehold.co/80x80/1A3A24/white?text=Cert">
      <h3>Certificates</h3>
      <p>Earn and view your achievements</p>
      <a href="certificates.php" class="module-btn">My Certificates</a>
    </div>

    <div class="module-card">
      <img src="https://placehold.co/80x80/0F2B14/white?text=Plan">
      <h3>Study Planner</h3>
      <p>Plan your weekly learning schedule</p>
      <a href="planner.php" class="module-btn">Plan Your Week</a>
    </div>
  </div>

</div>

<div class="footer">
  <p>© 2026 LearnSmart — Your personalized AI co-pilot</p>
</div>

</body>
</html>