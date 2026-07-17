<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Contacts — Quasar</title>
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
    <a href="contacts.php" class="active">Contacts</a>
    <a href="about.php">About Us</a>
    <a href="register.php">Registration</a>
  </aside>

  <main>
    <section class="page-title">
      <div class="container">
        <div class="breadcrumbs">Home / Contacts</div>
        <h1>Contact us</h1>
        <p class="section-subtitle">Leave a course request and we will reply by email or messenger.</p>
      </div>
    </section>

    <section class="section">
      <div class="container" style="display:grid; grid-template-columns:1fr 1fr; gap:18px;">
        <div class="card contact-card">
          <h3>Contact information</h3>
          <p style="margin-top:10px;">Email: study@quasarcourses.com</p>
          <p>Phone: +7 495 222 22 11</p>
          <p>Moscow, Tverskaya Street, 7, RU</p>
          <p style="margin-top:14px;">We are open daily from 10:00 to 19:00.</p>
        </div>

        <div class="card contact-card">
          <h3>Contact form</h3>
          <form class="form contact-form" style="margin-top:16px;">
            <input class="input" type="text" placeholder="Your name" required />
            <input class="input" type="email" placeholder="Your email" required />
            <select class="input" required>
              <option value="">Choose a topic</option>
              <option>Course enrollment</option>
              <option>Payment question</option>
              <option>Personal account</option>
              <option>Other</option>
            </select>
            <textarea placeholder="Your message" required></textarea>
            <button class="btn btn-primary" type="submit">Send</button>
          </form>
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