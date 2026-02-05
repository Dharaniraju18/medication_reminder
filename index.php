<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Medication Reminder System</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; scroll-behavior: smooth; }

    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(to right, #e0f7f4, #cdeef2);
      color: #222;
      min-height: 100vh;
    }

    nav {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 20px 50px;
      background: rgba(255, 255, 255, 0.9);
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      position: fixed;
      width: 100%;
      top: 0;
      z-index: 100;
    }

    .nav-left a, .nav-right a {
      color: #2a9df4;
      text-decoration: none;
      font-weight: bold;
      margin: 0 15px;
      font-size: 16px;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .nav-left a:hover, .nav-right a:hover {
      color: #007acc;
      transform: translateY(-2px);
    }

    .nav-right a.button {
      background-color: #2a9df4;
      color: white;
      padding: 10px 20px;
      border-radius: 5px;
      transition: 0.3s;
    }

    .nav-right a.button:hover {
      background-color: #007acc;
      transform: translateY(-2px);
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    header {
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      height: 100vh;
      text-align: center;
      padding-top: 80px;
      position: relative;
      overflow: hidden;
    }

    header::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: url('https://images.unsplash.com/photo-1579684385127-1ef15d508118?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80') no-repeat center center/cover;
      opacity: 0.1;
      z-index: -1;
    }

    header h1 {
      font-size: 50px;
      margin-bottom: 10px;
      color: #2a9df4;
      text-shadow: 1px 1px 3px rgba(0,0,0,0.1);
    }

    header p {
      font-size: 22px;
      max-width: 600px;
      color: #333;
      margin-bottom: 30px;
    }

    .cta-buttons {
      display: flex;
      gap: 20px;
      margin-top: 20px;
    }

    .cta-button {
      padding: 12px 25px;
      border-radius: 5px;
      font-weight: bold;
      text-decoration: none;
      transition: all 0.3s ease;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .cta-button.primary {
      background-color: #2a9df4;
      color: white;
    }

    .cta-button.secondary {
      background-color: white;
      color: #2a9df4;
      border: 2px solid #2a9df4;
    }

    .cta-button:hover {
      transform: translateY(-3px);
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .cta-button.primary:hover {
      background-color: #007acc;
    }

    .cta-button.secondary:hover {
      background-color: #f0f9ff;
    }

    footer {
      background: rgba(255, 255, 255, 0.8);
      color: #2a9df4;
      text-align: center;
      padding: 30px 15px;
      font-size: 16px;
      position: relative;
      bottom: 0;
      width: 100%;
    }

    .footer-content {
      max-width: 1200px;
      margin: 0 auto;
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .social-links {
      display: flex;
      gap: 20px;
      margin: 20px 0;
    }

    .social-links a {
      color: #2a9df4;
      font-size: 24px;
      transition: all 0.3s ease;
    }

    .social-links a:hover {
      color: #007acc;
      transform: translateY(-3px);
    }

    .modal {
      display: none;
      position: fixed;
      z-index: 1000;
      left: 0; top: 0;
      width: 100%; height: 100%;
      background-color: rgba(0, 0, 0, 0.7);
      align-items: center;
      justify-content: center;
      backdrop-filter: blur(5px);
      overflow-y: auto; /* Enable scrolling if needed */
    }

    .modal-content {
      background: white;
      color: #333;
      max-width: 400px;
      width: 90%;
      padding: 25px;
      border-radius: 10px;
      position: relative;
      animation: fadeIn 0.3s ease-in-out;
      box-shadow: 0 10px 25px rgba(0,0,0,0.2);
      max-height: 90vh; /* Set maximum height */
      overflow-y: auto; /* Enable scrolling if content exceeds height */
    }

    .modal-content h2 {
      color: #2a9df4;
      margin-bottom: 15px;
      text-align: center;
      font-size: 22px;
    }

    .close-btn {
      position: absolute;
      right: 15px;
      top: 10px;
      font-size: 22px;
      cursor: pointer;
      color: #999;
      transition: all 0.3s ease;
    }

    .close-btn:hover {
      color: #333;
      transform: rotate(90deg);
    }

    .modal form input,
    .modal form select,
    .modal form button {
      width: 100%;
      margin: 8px 0;
      padding: 10px;
      font-size: 14px;
      border: 1px solid #ddd;
      border-radius: 5px;
      transition: all 0.3s ease;
    }

    .modal form input:focus,
    .modal form select:focus {
      border-color: #2a9df4;
      outline: none;
      box-shadow: 0 0 0 3px rgba(42, 157, 244, 0.2);
    }

    .modal form button {
      background: #2a9df4;
      color: white;
      border: none;
      font-weight: bold;
      cursor: pointer;
      border-radius: 5px;
      margin-top: 15px;
    }

    .modal form button:hover {
      background: #007acc;
    }

    .password-container {
      position: relative;
    }

    .password-toggle {
      position: absolute;
      right: 10px;
      top: 50%;
      transform: translateY(-50%);
      cursor: pointer;
      color: #999;
      font-size: 14px;
    }

    .switch-link {
      text-align: center;
      font-size: 13px;
      margin-top: 8px;
    }

    .switch-link a {
      color: #2a9df4;
      text-decoration: underline;
      cursor: pointer;
    }

    #register-message {
      text-align: center;
      color: red;
      margin-top: 8px;
      font-size: 13px;
    }

    .form-group {
      margin-bottom: 12px;
    }

    .form-group label {
      display: block;
      margin-bottom: 3px;
      font-weight: 500;
      color: #555;
      font-size: 14px;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: scale(0.95); }
      to { opacity: 1; transform: scale(1); }
    }

    /* Responsive styles */
    @media (max-width: 768px) {
      nav {
        padding: 15px 20px;
        flex-direction: column;
      }

      .nav-left, .nav-right {
        width: 100%;
        justify-content: center;
        margin: 5px 0;
      }

      header h1 {
        font-size: 36px;
      }

      header p {
        font-size: 18px;
        padding: 0 20px;
      }

      .cta-buttons {
        flex-direction: column;
        gap: 10px;
      }
      
      .modal-content {
        max-width: 90%;
        padding: 20px;
      }
    }
  </style>
</head>
<body>

  <!-- NAVBAR -->
  <nav>
    <div class="nav-left">
      <a onclick="openModal('about')"><i class="fas fa-info-circle"></i> About Us</a>
      <a onclick="openModal('features')"><i class="fas fa-star"></i> Features</a>
    </div>
    <div class="nav-right">
      <a class="button" onclick="openModal('login')"><i class="fas fa-sign-in-alt"></i> Login</a>
      <a class="button" onclick="openModal('register')"><i class="fas fa-user-plus"></i> Register</a>
    </div>
  </nav>

  <!-- HERO SECTION -->
  <header>
    <h1>Medication Reminder System</h1>
    <p>Stay on track with your medications, improve your health, and never miss a dose again with our intelligent reminder system.</p>
    <div class="cta-buttons">
      <a href="#" class="cta-button primary" onclick="openModal('register')">
        <i class="fas fa-user-plus"></i> Get Started
      </a>
      <a href="#" class="cta-button secondary" onclick="openModal('features')">
        <i class="fas fa-play-circle"></i> How It Works
      </a>
    </div>
  </header>

  <!-- About Modal -->
  <div class="modal" id="aboutModal">
    <div class="modal-content">
      <span class="close-btn" onclick="closeModal('about')">&times;</span>
      <h2>About the System</h2>
      <p>A web-based application that allows users to add medications with reminder times. The system automatically sends SMS reminders to the user's verified phone number at the scheduled time using the Twilio API. It features a dashboard to manage medications and uses Windows Task Scheduler to run reminders every minute.</p>
    </div>
  </div>

  <!-- Features Modal -->
  <div class="modal" id="featuresModal">
    <div class="modal-content">
      <span class="close-btn" onclick="closeModal('features')">&times;</span>
      <h2>Key Features</h2>
      <div style="margin-top: 20px;">
        <div style="display: flex; align-items: center; margin-bottom: 15px;">
          <i class="fas fa-check-circle" style="color: #2a9df4; margin-right: 10px; font-size: 20px;"></i>
          <span>🕒 Schedule and manage Medications</span>
        </div>
        <div style="display: flex; align-items: center; margin-bottom: 15px;">
          <i class="fas fa-check-circle" style="color: #2a9df4; margin-right: 10px; font-size: 20px;"></i>
          <span>➕Add, edit, and delete medications</span>
        </div>
        <div style="display: flex; align-items: center; margin-bottom: 15px;">
          <i class="fas fa-check-circle" style="color: #2a9df4; margin-right: 10px; font-size: 20px;"></i>
          <span>📱Mobile-friendly interface</span>
        </div>
        <div style="display: flex; align-items: center; margin-bottom: 15px;">
          <i class="fas fa-check-circle" style="color: #2a9df4; margin-right: 10px; font-size: 20px;"></i>
          <span>📅View today's medication schedule and total medicines at a glance</span>
        </div>
      </div>
    </div>
  </div>

  <!-- Login Modal -->
  <div class="modal" id="loginModal">
    <div class="modal-content">
      <span class="close-btn" onclick="closeModal('login')">&times;</span>
      <h2>Login</h2>
      <form method="POST" action="auth/login_process.php">
        <div class="form-group">
          <label for="login-email">Email</label>
          <input type="email" id="login-email" name="email" placeholder="Enter your email" required>
        </div>
        <div class="form-group password-container">
          <label for="login-password">Password</label>
          <input type="password" id="login-password" name="password" placeholder="Enter your password" required>
          <i class="fas fa-eye password-toggle" onclick="togglePassword('login-password', this)"></i>
        </div>
        <button type="submit"><i class="fas fa-sign-in-alt"></i> Login</button>
        <div class="switch-link">
          Don't have an account? <a onclick="switchToRegister()">Register here</a>
        </div>
      </form>
    </div>
  </div>

  <!-- Register Modal -->
  <div class="modal" id="registerModal">
    <div class="modal-content">
      <span class="close-btn" onclick="closeModal('register')">&times;</span>
      <h2>Register</h2>
      <form method="POST" action="auth/register_process.php">
        <div class="form-group">
          <label for="register-name">Full Name</label>
          <input type="text" id="register-name" name="name" placeholder="Enter your full name" required>
        </div>
        <div class="form-group">
          <label for="register-email">Email</label>
          <input type="email" id="register-email" name="email" placeholder="Enter your email" required>
        </div>
        <div class="form-group">
          <label for="register-gender">Gender</label>
          <select id="register-gender" name="gender" required>
            <option value="" disabled selected>Select Gender</option>
            <option>Male</option>
            <option>Female</option>
            <option>Other</option>
            <option>Prefer not to say</option>
          </select>
        </div>
        <div class="form-group">
          <label for="register-phone">Phone Number</label>
          <input type="text" id="register-phone" name="phone" placeholder="Enter phone number (e.g., +919876543210)" pattern="^\+91[6-9]{1}[0-9]{9}$" required>
          <small style="display: block; margin-top: 5px; color: #666; font-size: 12px;">Format: +91 followed by 10-digit number</small>
        </div>
        <div class="form-group password-container">
          <label for="register-password">Password</label>
          <input type="password" id="register-password" name="password" placeholder="Create a password" required>
          <i class="fas fa-eye password-toggle" onclick="togglePassword('register-password', this)"></i>
        </div>
        <div class="form-group password-container">
          <label for="register-confirm">Confirm Password</label>
          <input type="password" id="register-confirm" name="confirm_password" placeholder="Confirm your password" required>
          <i class="fas fa-eye password-toggle" onclick="togglePassword('register-confirm', this)"></i>
        </div>
        <button type="submit"><i class="fas fa-user-plus"></i> Register</button>
        <div class="switch-link">
          Already have an account? <a onclick="switchToLogin()">Login here</a>
        </div>
      </form>
      <div id="register-message"></div>
    </div>
  </div>

  

  <!-- FOOTER -->
  <footer>
    <div class="footer-content">
      <h3>Medication Reminder System</h3>
      <p>Helping you stay healthy one dose at a time</p>
      <div class="social-links">
        <a href="#"><i class="fab fa-facebook"></i></a>
        <a href="#"><i class="fab fa-twitter"></i></a>
        <a href="#"><i class="fab fa-instagram"></i></a>
        <a href="#"><i class="fab fa-linkedin"></i></a>
      </div>
      <p>&copy; 2023 Medication Reminder System. All rights reserved.</p>
      <p style="margin-top: 10px; font-size: 14px;">
        <a href="#" style="color: #2a9df4; text-decoration: none; margin: 0 10px;">Privacy Policy</a>
        <a href="#" style="color: #2a9df4; text-decoration: none; margin: 0 10px;">Terms of Service</a>
        <a href="#" style="color: #2a9df4; text-decoration: none; margin: 0 10px;">Contact Us</a>
      </p>
    </div>
  </footer>

  <!-- SCRIPT -->
  <script>
  function openModal(type) {
    document.getElementById(type + 'Modal').style.display = 'flex';
  }

  function closeModal(type) {
    document.getElementById(type + 'Modal').style.display = 'none';
  }

  function switchToLogin() {
    closeModal('register');
    openModal('login');
  }

  function switchToRegister() {
    closeModal('login');
    openModal('register');
  }

  function togglePassword(inputId, icon) {
    const input = document.getElementById(inputId);
    if (input.type === 'password') {
      input.type = 'text';
      icon.classList.remove('fa-eye');
      icon.classList.add('fa-eye-slash');
    } else {
      input.type = 'password';
      icon.classList.remove('fa-eye-slash');
      icon.classList.add('fa-eye');
    }
  }

  window.onload = function () {
    const params = new URLSearchParams(window.location.search);
    const status = params.get('status');
    if (status) {
      openModal("register");
      const msg = document.getElementById("register-message");
      if (status === "exists") msg.innerText = "⚠️ Email already registered. Please login instead.";
      if (status === "nomatch") msg.innerText = "❌ Passwords do not match. Please try again.";
      if (status === "invalidphone") msg.innerText = "❌ Invalid phone number. Please use format +91 followed by 10-digit number.";
      if (status === "success") {
        msg.style.color = "green";
        msg.innerHTML = "✅ <strong>Registered successfully!</strong> Redirecting to login...";
        setTimeout(() => {
          closeModal("register");
          openModal("login");
        }, 1500);
      }
    }
  }   
</script>

</body>
</html>