<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login — Quasar</title>
  <link rel="stylesheet" href="styles.css" />
</head>
<body>
  <header class="topbar">
    <div class="container nav">

        <div class="nav-left">

            <button class="side-menu-btn" type="button">
    <span></span>
    <span></span>
    <span></span>
</button>

            <button class="theme-btn" type="button">
                🌙
            </button>

        </div>

        <a href="index.php" class="logo">
            <span class="logo-red">Q</span>uasar
        </a>

        <div class="nav-right">

            <a href="https://www.instagram.com/" target="_blank" rel="noopener" aria-label="Instagram">
  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
    <rect x="3" y="3" width="18" height="18" rx="5"></rect>
    <circle cx="12" cy="12" r="4.2"></circle>
    <circle cx="17.5" cy="6.5" r="1"></circle>
  </svg>
</a>

            <a href="https://telegram.org/" target="_blank" rel="noopener" aria-label="Telegram">
  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
    <path d="M21 5L2 12l7 3 2 6 4-5 5 4 3-15z"></path>
  </svg>
</a>

            <a href="https://www.youtube.com/" target="_blank" rel="noopener" aria-label="Youtube">
  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
    <rect x="3" y="6" width="18" height="12" rx="3"></rect>
    <path d="M10 9l5 3-5 3V9z"></path>
  </svg>
</a>

        </div>

    </div>
</header>

  <aside class="side-panel" aria-label="Side menu">
    <span class="side-panel-title">Navigation</span>
    <a href="index.php">Home</a>
    <a href="courses.php">Courses</a>
    <a href="news.php">News</a>
    <a href="faq.php">FAQ</a>
    <a href="contacts.php">Contacts</a>
    <a href="about.php">About Us</a>
    <a href="register.php">Registration</a>
  </aside>

  <main>
    <section class="page-title">
      <div class="container">
        <div class="breadcrumbs">Home / Login</div>
        <h1>Log in to your account</h1>
        <p class="section-subtitle">Enter your email and password to access your account.</p>
      </div>
    </section>

    <section class="section">
      <div class="container" style="max-width: 760px;">
        <div class="card">
          <h3>Login</h3>
          <form class="form login-form"
      action="php/login.php"
      method="POST" 
      style="margin-top:16px;">
            <input class= "input" type = "email" name = "email" placeholder = "Email" required style="width:100%;">
            <input class ="input" type = "password" name = "password" placeholder = "Password" required style="width:100%;">
            <button class="btn btn-primary" type="submit">Log in</button>
          </form>

          <div id="login-error" style="color:var(--accent); font-size:14px; margin-top:10px; display:none;"></div>

          <div style="margin-top:18px; display:flex; flex-direction:column; gap:8px; padding-left:0;">
            <a href="register.php" style="color:var(--accent); font-size:14px; text-decoration:none;">No account?</a>
            <a href="restore.php" style="color:var(--accent); font-size:14px; text-decoration:none;">Forgot password?</a>           
          </div>
        </div>
      </div>
    </section>
  </main>

  <footer class="footer">
  <div class="container footer-row">
    <div>© 2026 Quasar. All rights reserved.</div>

    <div class="footer-links">
      <a href="#" class="footer-link">Privacy Policy</a>
      <a href="#" class="footer-link">Terms of Service</a>
    </div>
  </div>
</footer>

  <script src="script.js"></script>
</body>
</html>