<?php
// ===============================================
// FILE: services.php
// Description: Services page showing all learning offerings
// ===============================================
require_once 'config/database.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Services | LearnSmart</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Segoe UI', system-ui; background: #F9FBF9; color: #0A0F0C; }
    :root { --dark-green: #0F2B14; --accent-green: #2A6E3A; --light-mint: #E6F0E8; --pure-white: #FFFFFF; }
    .navbar { background-color: #0F2B14; padding: 18px 32px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; }
    .navbar h2 { color: white; margin: 0; }
    .nav-links a { color: #E6F0E8; text-decoration: none; margin-left: 28px; font-weight: 500; transition: 0.2s; }
    .nav-links a:hover { color: white; text-decoration: underline; }
    .container { max-width: 1280px; margin: 0 auto; padding: 0 24px; }
    .page-header { background: linear-gradient(135deg, #0F2B14 0%, #1A3A24 100%); color: white; padding: 60px 0; text-align: center; margin-bottom: 50px; }
    .page-header h1 { font-size: 3rem; margin-bottom: 16px; }
    .page-header p { font-size: 1.2rem; opacity: 0.9; max-width: 700px; margin: 0 auto; }
    .services-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 32px; margin: 50px 0 60px; }
    .service-card { background: var(--pure-white); border-radius: 32px; padding: 36px 28px; box-shadow: 0 12px 28px rgba(0,0,0,0.05); transition: transform 0.3s ease, box-shadow 0.3s ease; border: 1px solid #E2E8E2; }
    .service-card:hover { transform: translateY(-8px); box-shadow: 0 20px 40px rgba(0,0,0,0.1); }
    .service-icon { width: 80px; height: 80px; background: var(--light-mint); border-radius: 28px; display: flex; align-items: center; justify-content: center; margin-bottom: 24px; font-size: 2.5rem; }
    .service-card h3 { color: var(--dark-green); font-size: 1.6rem; margin-bottom: 16px; }
    .service-card p { color: #4A5B4E; line-height: 1.6; margin-bottom: 20px; }
    .service-features { list-style: none; margin: 20px 0; }
    .service-features li { padding: 8px 0; color: #2C4A2E; display: flex; align-items: center; gap: 10px; }
    .service-features li:before { content: "✓"; color: var(--accent-green); font-weight: bold; font-size: 1.2rem; }
    .btn-service { display: inline-block; background: var(--dark-green); color: white; padding: 12px 28px; border-radius: 40px; text-decoration: none; font-weight: 600; margin-top: 16px; transition: 0.2s; }
    .btn-service:hover { background: var(--accent-green); transform: translateY(-2px); }
    .pricing-section { background: var(--light-mint); border-radius: 48px; padding: 50px 40px; margin: 40px 0 60px; text-align: center; }
    .pricing-grid { display: flex; flex-wrap: wrap; gap: 30px; justify-content: center; margin-top: 40px; }
    .pricing-card { background: white; border-radius: 32px; padding: 32px; flex: 1; min-width: 260px; box-shadow: 0 8px 20px rgba(0,0,0,0.05); }
    .pricing-card h3 { color: var(--dark-green); font-size: 1.8rem; }
    .price { font-size: 2.5rem; font-weight: 800; color: var(--accent-green); margin: 20px 0; }
    .footer { background-color: var(--dark-green); color: #CCDDCC; text-align: center; padding: 32px 24px; margin-top: 40px; }
    .footer a { color: #CCDDCC; text-decoration: none; margin: 0 8px; }
    .footer a:hover { color: white; }
    @media (max-width: 700px) { .navbar { flex-direction: column; gap: 12px; } .nav-links a { margin: 0 12px; } .page-header h1 { font-size: 2rem; } }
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
      <?php if(isset($_SESSION['user_id'])): ?>
        <a href="dashboard.php">Dashboard</a>
        <a href="logout.php">Logout</a>
      <?php else: ?>
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
      <?php endif; ?>
    </div>
  </div>

  <div class="page-header">
    <div class="container">
      <h1>Our Learning Services</h1>
      <p>Comprehensive AI-powered educational solutions designed for modern learners and organizations</p>
    </div>
  </div>

  <div class="container">
    <div class="services-grid">
      <div class="service-card">
        <div class="service-icon">📚</div>
        <h3>Adaptive Course Engine</h3>
        <p>Real-time difficulty adjustment, personalized quizzes, and concept reinforcement powered by machine learning algorithms.</p>
        <ul class="service-features">
          <li>Dynamic difficulty scaling</li>
          <li>Personalized learning paths</li>
          <li>Intelligent content recommendations</li>
        </ul>
        <a href="register.php" class="btn-service">Start Learning</a>
      </div>

      <div class="service-card">
        <div class="service-icon">📊</div>
        <h3>Progress Analytics</h3>
        <p>Detailed dashboards, performance insights, and weekly reports for learners and mentors to track growth effectively.</p>
        <ul class="service-features">
          <li>Real-time progress tracking</li>
          <li>Skill gap analysis</li>
          <li>Weekly performance reports</li>
        </ul>
        <a href="register.php" class="btn-service">View Analytics</a>
      </div>

      <div class="service-card">
        <div class="service-icon">🤖</div>
        <h3>Smart Mentor AI</h3>
        <p>24/7 AI tutor for instant doubt resolution, coding assistance, and concept clarification across all subjects.</p>
        <ul class="service-features">
          <li>Instant query resolution</li>
          <li>Code debugging assistance</li>
          <li>Step-by-step explanations</li>
        </ul>
        <a href="register.php" class="btn-service">Try AI Mentor</a>
      </div>

      <div class="service-card">
        <div class="service-icon">🏢</div>
        <h3>Corporate Training</h3>
        <p>Tailored learning paths for teams, skill gap analysis, enterprise reporting, and compliance training solutions.</p>
        <ul class="service-features">
          <li>Custom team onboarding</li>
          <li>Enterprise analytics dashboard</li>
          <li>Certification management</li>
        </ul>
        <a href="contact.php" class="btn-service">Contact Sales</a>
      </div>

      <div class="service-card">
        <div class="service-icon">📝</div>
        <h3>Assessment Builder</h3>
        <p>Create custom quizzes, assignments, and exams with automatic grading and detailed feedback generation.</p>
        <ul class="service-features">
          <li>Custom question bank</li>
          <li>Automated grading</li>
          <li>Performance analytics</li>
        </ul>
        <a href="register.php" class="btn-service">Build Assessment</a>
      </div>

      <div class="service-card">
        <div class="service-icon">🎓</div>
        <h3>Certification Programs</h3>
        <p>Industry-recognized certificates upon course completion, verifiable on blockchain for authenticity.</p>
        <ul class="service-features">
          <li>Verified digital certificates</li>
          <li>Shareable on LinkedIn</li>
          <li>Lifetime access</li>
        </ul>
        <a href="register.php" class="btn-service">Explore Programs</a>
      </div>
    </div>

    <div class="pricing-section">
      <h2 style="color: var(--dark-green); font-size: 2rem;">Simple, Transparent Pricing</h2>
      <p style="margin-bottom: 20px;">Choose the plan that fits your learning goals</p>
      <div class="pricing-grid">
        <div class="pricing-card">
          <h3>Basic</h3>
          <div class="price">Free</div>
          <p>Access to basic courses and community support</p>
          <ul class="service-features" style="text-align: left; margin-top: 20px;">
            <li>5 free courses</li>
            <li>Basic progress tracking</li>
            <li>Community forum access</li>
          </ul>
          <a href="register.php" class="btn-service" style="margin-top: 30px;">Get Started</a>
        </div>
        <div class="pricing-card" style="border: 2px solid var(--accent-green);">
          <h3>Pro</h3>
          <div class="price">$29<span style="font-size: 1rem;">/month</span></div>
          <p>Full access to all features and premium content</p>
          <ul class="service-features" style="text-align: left; margin-top: 20px;">
            <li>All 150+ courses</li>
            <li>AI Mentor access</li>
            <li>Advanced analytics</li>
            <li>Verified certificates</li>
          </ul>
          <a href="register.php" class="btn-service" style="margin-top: 30px;">Start Pro Trial</a>
        </div>
        <div class="pricing-card">
          <h3>Enterprise</h3>
          <div class="price">Custom</div>
          <p>Tailored solutions for organizations and teams</p>
          <ul class="service-features" style="text-align: left; margin-top: 20px;">
            <li>Custom learning paths</li>
            <li>SSO integration</li>
            <li>Dedicated account manager</li>
            <li>API access</li>
          </ul>
          <a href="contact.php" class="btn-service" style="margin-top: 30px;">Contact Us</a>
        </div>
      </div>
    </div>
  </div>

  <div class="footer">
    <p>© 2026 LearnSmart — Personalized AI Learning Platform. All rights reserved.</p>
    <p style="margin-top: 12px;">
      <a href="about.php">About</a> | 
      <a href="services.php">Services</a> | 
      <a href="contact.php">Contact</a> | 
      <a href="privacy.php">Privacy Policy</a>
    </p>
  </div>
</body>
</html>