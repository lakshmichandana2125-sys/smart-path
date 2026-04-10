<!-- 
  ==========================================================
  FILE: index.php (Main Homepage)
  Description: Landing page with hero, features, stats, testimonials, CTA
  Theme: Dark Green + White + Black, no emojis, multiple sections (8+)
  ==========================================================
-->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
  <title>LearnSmart | AI Personalized Learning</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    body {
      font-family: 'Segoe UI', 'Inter', system-ui, -apple-system, 'Roboto', sans-serif;
      background-color: #F9FBF9;
      color: #0A0F0C;
      line-height: 1.5;
    }
    /* Color Theme: Dark Green (#0F2B14) , White (#FFFFFF) , Black (#111) */
    :root {
      --dark-green: #0F2B14;
      --deep-forest: #1A3A24;
      --accent-green: #2A6E3A;
      --light-mint: #E6F0E8;
      --pure-white: #FFFFFF;
      --near-black: #0A0F0C;
    }
    .container {
      max-width: 1280px;
      margin: 0 auto;
      padding: 0 24px;
    }
    /* reusable button */
    .btn {
      display: inline-block;
      background-color: var(--dark-green);
      color: white;
      padding: 12px 28px;
      border-radius: 40px;
      font-weight: 600;
      text-decoration: none;
      border: none;
      cursor: pointer;
      transition: all 0.2s ease;
      font-size: 1rem;
    }
    .btn-outline {
      background: transparent;
      border: 2px solid var(--dark-green);
      color: var(--dark-green);
    }
    .btn-outline:hover {
      background: var(--dark-green);
      color: white;
    }
    .btn:hover {
      background-color: var(--accent-green);
      transform: translateY(-2px);
    }
    section {
      padding: 80px 0;
      border-bottom: 1px solid #E2E8E2;
    }
    h2 {
      font-size: 2.2rem;
      margin-bottom: 16px;
      color: var(--dark-green);
    }
    .grid-3 {
      display: flex;
      flex-wrap: wrap;
      gap: 32px;
      justify-content: center;
      margin-top: 40px;
    }
    .card {
      background: white;
      border-radius: 28px;
      padding: 32px 24px;
      text-align: center;
      box-shadow: 0 12px 28px rgba(0,0,0,0.05);
      flex: 1;
      min-width: 240px;
      transition: 0.2s;
      border: 1px solid #e0e8e0;
    }
    .card img {
      width: 80px;
      height: 80px;
      object-fit: cover;
      border-radius: 50%;
      margin-bottom: 20px;
    }
    .hero {
      text-align: center;
      padding: 80px 0 60px;
      background: linear-gradient(135deg, #F0F6EF 0%, #FFFFFF 100%);
    }
    .hero h1 {
      font-size: 3.2rem;
      color: var(--dark-green);
      margin-bottom: 16px;
    }
    .hero-img {
      max-width: 70%;
      margin: 32px auto;
      border-radius: 32px;
      box-shadow: 0 20px 35px rgba(0,0,0,0.1);
    }
    .footer {
      background-color: var(--dark-green);
      color: #CCDDCC;
      text-align: center;
      padding: 32px 24px;
      font-size: 0.9rem;
    }
    .navbar {
      background-color: var(--dark-green);
      padding: 18px 32px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      color: white;
    }
    .navbar h2 {
      color: white;
      margin: 0;
    }
    .nav-links a {
      color: #E6F0E8;
      text-decoration: none;
      margin-left: 28px;
      font-weight: 500;
      transition: 0.2s;
    }
    .nav-links a:hover {
      color: white;
      text-decoration: underline;
    }
    @media (max-width: 700px) {
      .navbar { flex-direction: column; gap: 12px; }
      .nav-links a { margin: 0 12px; }
      .hero h1 { font-size: 2.2rem; }
      .hero-img { max-width: 95%; }
    }
    .stats-grid {
      display: flex;
      justify-content: space-around;
      flex-wrap: wrap;
      gap: 30px;
      background: var(--light-mint);
      padding: 50px 20px;
      border-radius: 48px;
    }
    .stat-item {
      text-align: center;
    }
    .stat-number {
      font-size: 2.8rem;
      font-weight: 800;
      color: var(--dark-green);
    }
    .testimonial-card {
      background: white;
      padding: 30px;
      border-radius: 28px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.03);
      border-left: 8px solid var(--accent-green);
    }
  </style>
</head>
<body>
  <!-- include navbar (inline representation) -->
  <div class="navbar">
    <h2>LearnSmart</h2>
    <div class="nav-links">
      <a href="index.php">Home</a>
      <a href="about.php">About</a>
      <a href="services.php">Services</a>
      <a href="contact.php">Contact</a>
      <a href="login.php">Login</a>
      <a href="register.php">Register</a>
      <a href="dashboard.php">Dashboard</a>
    </div>
  </div>

  <main>
    <!-- SECTION 1: Hero -->
    <div class="hero">
      <div class="container">
        <h1>Personalized Learning</h1>
        <p style="font-size: 1.3rem; color: #2C4A2E;">Learn smarter with AI-powered recommendations</p>
        <img src="https://placehold.co/900x400/E6F0E8/1A3A24?text=Adaptive+Learning+Journey" alt="Learning illustration" class="hero-img" style="width:100%; max-width: 800px;">
        <div style="margin-top: 32px;">
          <a href="register.php" class="btn">Get Started Free</a>
          <a href="services.php" class="btn btn-outline" style="margin-left: 16px;">Explore Features</a>
        </div>
      </div>
    </div>

    <!-- SECTION 2: Features Grid -->
    <section>
      <div class="container">
        <h2 style="text-align: center;">Our Core Features</h2>
        <p style="text-align: center; color: #3A5A3E; max-width: 700px; margin: 0 auto 20px;">Smart tools designed to elevate your learning experience</p>
        <div class="grid-3">
          <div class="card"><img src="https://placehold.co/100x100/2A6E3A/FFFFFF?text=AI" alt="adaptive icon"><h3>Adaptive Learning</h3><p>Customized paths based on your pace and knowledge gaps.</p></div>
          <div class="card"><img src="https://placehold.co/100x100/1A3A24/FFFFFF?text=Track" alt="progress"><h3>Progress Tracking</h3><p>Visual dashboards and insights to monitor your growth.</p></div>
          <div class="card"><img src="https://placehold.co/100x100/0F2B14/FFFFFF?text=Smart" alt="recommendations"><h3>Smart Recommendations</h3><p>AI-driven course & resource suggestions for maximum impact.</p></div>
        </div>
      </div>
    </section>

    <!-- SECTION 3: Stats / Achievements -->
    <section style="background-color: #F4F9F2;">
      <div class="container">
        <h2 style="text-align: center;">Impact in Numbers</h2>
        <div class="stats-grid">
          <div class="stat-item"><div class="stat-number">50K+</div><p>Active Learners</p></div>
          <div class="stat-item"><div class="stat-number">98%</div><p>Completion Rate</p></div>
          <div class="stat-item"><div class="stat-number">150+</div><p>Expert Courses</p></div>
          <div class="stat-item"><div class="stat-number">4.9</div><p>User Rating</p></div>
        </div>
      </div>
    </section>

    <!-- SECTION 4: Learning Paths preview (two cards) -->
    <section>
      <div class="container">
        <h2 style="text-align: center;">Popular Learning Paths</h2>
        <div class="grid-3">
          <div class="card"><img src="https://placehold.co/100x100/2A6E3A/white?text=Math" alt="Mathematics"><h3>Mathematics</h3><p>Algebra, Calculus & Data Science fundamentals.</p><button class="btn" style="margin-top: 12px;">Explore</button></div>
          <div class="card"><img src="https://placehold.co/100x100/1A3A24/white?text=Code" alt="Programming"><h3>Programming</h3><p>Python, JavaScript, Web Development bootcamp.</p><button class="btn" style="margin-top: 12px;">Explore</button></div>
          <div class="card"><img src="https://placehold.co/100x100/0F2B14/white?text=AI" alt="AI & ML"><h3>AI & Machine Learning</h3><p>From basics to neural networks with projects.</p><button class="btn" style="margin-top: 12px;">Explore</button></div>
        </div>
      </div>
    </section>

    <!-- SECTION 5: Testimonials -->
    <section style="background-color: #FFFFFF;">
      <div class="container">
        <h2 style="text-align: center;">Success Stories</h2>
        <div class="grid-3">
          <div class="testimonial-card"><p>"LearnSmart transformed my career. The AI recommendations helped me master data science in 6 months."</p><p style="margin-top: 16px; font-weight: bold;">— Priya K.</p></div>
          <div class="testimonial-card"><p>"Incredible platform for personalized learning. The dashboard tracks everything I need."</p><p style="margin-top: 16px; font-weight: bold;">— James R.</p></div>
          <div class="testimonial-card"><p>"Best adaptive learning tool I've ever used. The progress insights keep me motivated daily."</p><p style="margin-top: 16px; font-weight: bold;">— Maria G.</p></div>
        </div>
      </div>
    </section>

    <!-- SECTION 6: How It Works (steps) -->
    <section>
      <div class="container">
        <h2 style="text-align: center;">How It Works</h2>
        <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 40px; margin-top: 40px;">
          <div style="text-align: center; max-width: 200px;"><div style="background: var(--dark-green); color: white; width: 50px; height: 50px; border-radius: 60px; display: inline-flex; align-items: center; justify-content: center; font-size: 1.8rem; font-weight: bold;">1</div><h3 style="margin: 16px 0 8px;">Sign Up</h3><p>Create your free account</p></div>
          <div style="text-align: center; max-width: 200px;"><div style="background: var(--dark-green); color: white; width: 50px; height: 50px; border-radius: 60px; display: inline-flex; align-items: center; justify-content: center; font-size: 1.8rem; font-weight: bold;">2</div><h3 style="margin: 16px 0 8px;">Set Goals</h3><p>Define learning objectives</p></div>
          <div style="text-align: center; max-width: 200px;"><div style="background: var(--dark-green); color: white; width: 50px; height: 50px; border-radius: 60px; display: inline-flex; align-items: center; justify-content: center; font-size: 1.8rem; font-weight: bold;">3</div><h3 style="margin: 16px 0 8px;">Learn & Adapt</h3><p>AI tailors your journey</p></div>
          <div style="text-align: center; max-width: 200px;"><div style="background: var(--dark-green); color: white; width: 50px; height: 50px; border-radius: 60px; display: inline-flex; align-items: center; justify-content: center; font-size: 1.8rem; font-weight: bold;">4</div><h3 style="margin: 16px 0 8px;">Track Growth</h3><p>Monitor achievements</p></div>
        </div>
      </div>
    </section>

    <!-- SECTION 7: CTA Banner -->
    <section style="background: var(--deep-forest); color: white; border-radius: 48px; margin: 40px auto; width: 90%; max-width: 1100px;">
      <div class="container" style="text-align: center; padding: 48px 24px;">
        <h2 style="color: white;">Ready to accelerate your learning journey?</h2>
        <p style="margin: 16px 0 28px;">Join thousands of students using AI-powered personalized learning.</p>
        <a href="register.php" class="btn" style="background: white; color: var(--dark-green);">Sign Up Now</a>
      </div>
    </section>

    <!-- SECTION 8: Blog / Latest Insights (optional extra) -->
    <section>
      <div class="container">
        <h2 style="text-align: center;">Latest Insights</h2>
        <div class="grid-3">
          <div class="card"><img src="https://placehold.co/100x100/2A6E3A/white?text=Blog" alt="article"><h3>5 AI Trends in Education</h3><p>Explore how machine learning personalizes learning paths.</p><a href="#" style="color: var(--accent-green);">Read more →</a></div>
          <div class="card"><img src="https://placehold.co/100x100/1A3A24/white?text=Guide" alt="guide"><h3>Study Smarter Not Harder</h3><p>Proven techniques to boost retention and focus.</p><a href="#" style="color: var(--accent-green);">Read more →</a></div>
          <div class="card"><img src="https://placehold.co/100x100/0F2B14/white?text=News" alt="news"><h3>LearnSmart Update: new features</h3><p>Real-time progress analytics just launched.</p><a href="#" style="color: var(--accent-green);">Read more →</a></div>
        </div>
      </div>
    </section>
  </main>

  <!-- footer -->
  <div class="footer">
    <p>© 2026 LearnSmart — Personalized AI Learning Platform. All rights reserved.</p>
    <p style="margin-top: 8px;"><a href="about.phpl" style="color: #CCDDCC; text-decoration: none;">About</a> | <a href="contact.html" style="color: #CCDDCC; text-decoration: none;">Contact</a> | <a href="services.html" style="color: #CCDDCC; text-decoration: none;">Services</a> | <a href="privacy.html" style="color: #CCDDCC; text-decoration: none;">Privacy</a></p>
  </div>
</body>
</html>