<?php
// ===============================================
// FILE: contact.php
// Description: Contact form with database storage for messages
// ===============================================
require_once 'config/database.php';

// Create contact_messages table if not exists
$pdo->exec("CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_read BOOLEAN DEFAULT 0
)");

$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);
    
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $error_message = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = 'Please enter a valid email address.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$name, $email, $subject, $message])) {
            $success_message = 'Thank you for reaching out! Our team will respond within 24 hours.';
            // Clear form data
            $name = $email = $subject = $message = '';
        } else {
            $error_message = 'Something went wrong. Please try again later.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact | LearnSmart</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Segoe UI', system-ui; background: #F9FBF9; color: #0A0F0C; }
    :root { --dark-green: #0F2B14; --accent-green: #2A6E3A; --light-mint: #E6F0E8; }
    .navbar { background-color: #0F2B14; padding: 18px 32px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; }
    .navbar h2 { color: white; margin: 0; }
    .nav-links a { color: #E6F0E8; text-decoration: none; margin-left: 28px; font-weight: 500; transition: 0.2s; }
    .nav-links a:hover { color: white; text-decoration: underline; }
    .container { max-width: 1200px; margin: 0 auto; padding: 0 24px; }
    .page-header { background: linear-gradient(135deg, #0F2B14 0%, #1A3A24 100%); color: white; padding: 50px 0; text-align: center; margin-bottom: 50px; }
    .page-header h1 { font-size: 2.8rem; margin-bottom: 16px; }
    .contact-grid { display: flex; flex-wrap: wrap; gap: 48px; margin-bottom: 60px; }
    .contact-form-container { flex: 2; min-width: 300px; background: white; padding: 40px; border-radius: 32px; box-shadow: 0 12px 28px rgba(0,0,0,0.05); border: 1px solid #E2E8E2; }
    .contact-info { flex: 1.2; min-width: 280px; }
    .form-group { margin-bottom: 24px; }
    label { display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-green); }
    input, select, textarea { width: 100%; padding: 14px 18px; border: 1px solid #CBD5C0; border-radius: 28px; font-size: 1rem; font-family: inherit; transition: 0.2s; background: white; }
    input:focus, select:focus, textarea:focus { outline: none; border-color: var(--accent-green); box-shadow: 0 0 0 3px rgba(42,110,58,0.1); }
    textarea { resize: vertical; min-height: 120px; }
    .btn-submit { background: var(--dark-green); color: white; border: none; padding: 14px 32px; border-radius: 40px; font-weight: bold; font-size: 1rem; cursor: pointer; transition: 0.2s; width: 100%; }
    .btn-submit:hover { background: var(--accent-green); transform: translateY(-2px); }
    .success-alert { background: #D1FAE5; color: #065F46; padding: 14px 20px; border-radius: 28px; margin-bottom: 24px; border-left: 4px solid #065F46; }
    .error-alert { background: #FEE2E2; color: #B91C1C; padding: 14px 20px; border-radius: 28px; margin-bottom: 24px; border-left: 4px solid #B91C1C; }
    .info-card { background: white; border-radius: 28px; padding: 28px; margin-bottom: 24px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); border: 1px solid #E2E8E2; }
    .info-card h3 { color: var(--dark-green); margin-bottom: 16px; font-size: 1.3rem; }
    .info-detail { display: flex; align-items: center; gap: 16px; margin-bottom: 20px; padding: 12px 0; border-bottom: 1px solid #E2E8E2; }
    .info-icon { width: 48px; height: 48px; background: var(--light-mint); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; }
    .info-text p { margin: 4px 0; color: #4A5B4E; }
    .info-text strong { color: var(--dark-green); }
    .map-placeholder { background: var(--light-mint); border-radius: 28px; padding: 40px; text-align: center; margin-top: 20px; }
    .footer { background-color: var(--dark-green); color: #CCDDCC; text-align: center; padding: 32px 24px; margin-top: 40px; }
    .footer a { color: #CCDDCC; text-decoration: none; margin: 0 8px; }
    @media (max-width: 700px) { .navbar { flex-direction: column; gap: 12px; } .nav-links a { margin: 0 12px; } .page-header h1 { font-size: 2rem; } .contact-grid { flex-direction: column; } }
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
      <h1>Get In Touch</h1>
      <p>We'd love to hear from you. Send us a message and our team will respond within 24 hours</p>
    </div>
  </div>

  <div class="container">
    <div class="contact-grid">
      <div class="contact-form-container">
        <h2 style="color: var(--dark-green); margin-bottom: 24px;">Send us a Message</h2>
        
        <?php if($success_message): ?>
          <div class="success-alert"><?php echo phpspecialchars($success_message); ?></div>
        <?php endif; ?>
        
        <?php if($error_message): ?>
          <div class="error-alert"><?php echo phpspecialchars($error_message); ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
          <div class="form-group">
            <label>Full Name *</label>
            <input type="text" name="name" value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : (isset($_SESSION['user_name']) ? htmlspecialchars($_SESSION['user_name']) : ''); ?>" required>
          </div>
          
          <div class="form-group">
            <label>Email Address *</label>
            <input type="email" name="email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : (isset($_SESSION['user_email']) ? htmlspecialchars($_SESSION['user_email']) : ''); ?>" required>
          </div>
          
          <div class="form-group">
            <label>Subject *</label>
            <select name="subject" required>
              <option value="">Select a subject</option>
              <option value="General Inquiry">General Inquiry</option>
              <option value="Technical Support">Technical Support</option>
              <option value="Billing Question">Billing Question</option>
              <option value="Partnership Opportunity">Partnership Opportunity</option>
              <option value="Course Recommendation">Course Recommendation</option>
              <option value="Other">Other</option>
            </select>
          </div>
          
          <div class="form-group">
            <label>Message *</label>
            <textarea name="message" placeholder="Please describe your question or feedback in detail..." required><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
          </div>
          
          <button type="submit" class="btn-submit">Send Message</button>
        </form>
      </div>
      
      <div class="contact-info">
        <div class="info-card">
          <h3>Contact Information</h3>
          <div class="info-detail">
            <div class="info-icon">📍</div>
            <div class="info-text">
              <strong>Visit Us</strong>
              <p>123 Learning Avenue<br>Tech Valley, San Francisco, CA 94105<br>United States</p>
            </div>
          </div>
          
          <div class="info-detail">
            <div class="info-icon">📧</div>
            <div class="info-text">
              <strong>Email Us</strong>
              <p>support@learnsmart.com</p>
              <p>sales@learnsmart.com</p>
            </div>
          </div>
          
          <div class="info-detail">
            <div class="info-icon">📞</div>
            <div class="info-text">
              <strong>Call Us</strong>
              <p>+1 (800) 123-4567</p>
              <p>Mon-Fri, 9:00 AM - 6:00 PM PST</p>
            </div>
          </div>
          
          <div class="info-detail">
            <div class="info-icon">💬</div>
            <div class="info-text">
              <strong>Live Chat</strong>
              <p>Available 24/7 for Pro users</p>
              <p>Click the chat icon in bottom right</p>
            </div>
          </div>
        </div>
        
        <div class="info-card">
          <h3>Office Hours</h3>
          <div class="info-detail" style="border-bottom: none;">
            <div class="info-text">
              <p><strong>Monday - Friday:</strong> 9:00 AM - 6:00 PM PST</p>
              <p><strong>Saturday:</strong> 10:00 AM - 2:00 PM PST</p>
              <p><strong>Sunday:</strong> Closed</p>
              <p style="margin-top: 12px; color: var(--accent-green);">Emergency support available 24/7 for Enterprise clients</p>
            </div>
          </div>
        </div>
        
        <div class="map-placeholder">
          <h3 style="color: var(--dark-green); margin-bottom: 16px;">Find Us Here</h3>
          <div style="background: #D1D5DB; height: 180px; border-radius: 24px; display: flex; align-items: center; justify-content: center;">
            <p style="color: #4B5563;">📍 Interactive Map</p>
          </div>
          <p style="margin-top: 12px; font-size: 0.85rem;">San Francisco Headquarters</p>
        </div>
      </div>
    </div>
    
    <div style="background: var(--light-mint); border-radius: 32px; padding: 40px; text-align: center; margin: 40px 0 20px;">
      <h2 style="color: var(--dark-green);">Frequently Asked Questions</h2>
      <p style="margin-bottom: 30px;">Quick answers to common questions</p>
      <div style="display: flex; flex-wrap: wrap; gap: 20px; justify-content: center;">
        <div style="flex: 1; min-width: 250px; text-align: left;">
          <strong style="color: var(--dark-green);">How do I reset my password?</strong>
          <p style="margin-top: 8px; color: #4A5B4E;">Click "Forgot Password" on the login page and follow the email instructions.</p>
        </div>
        <div style="flex: 1; min-width: 250px; text-align: left;">
          <strong style="color: var(--dark-green);">Can I change my subscription plan?</strong>
          <p style="margin-top: 8px; color: #4A5B4E;">Yes, you can upgrade or downgrade anytime from your dashboard settings.</p>
        </div>
        <div style="flex: 1; min-width: 250px; text-align: left;">
          <strong style="color: var(--dark-green);">Do you offer refunds?</strong>
          <p style="margin-top: 8px; color: #4A5B4E;">We offer a 14-day money-back guarantee for Pro subscriptions.</p>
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