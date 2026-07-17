<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Quasar — Language Courses</title>
  <link rel="stylesheet" href="styles.css" />
</head>
<body class="home-page">
  <header class="topbar">
    <div class="container nav">
        <div class="nav-left">
            <button class="side-menu-btn" type="button">
    <span></span>
    <span></span>
    <span></span>
</button>
            <button class="theme-btn" type="button" aria-label="Theme">
<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
<path d="M21 12.79A9 9 0 1 1 11.21 3
A7 7 0 0 0 21 12.79z"/>
</svg>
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
    <a href="index.php" class="active">Home</a>
    <a href="courses.php">Courses</a>
    <a href="news.php">News</a>
    <a href="faq.php">FAQ</a>
    <a href="contacts.php">Contacts</a>
    <a href="about.php">About Us</a>
    <a href="register.php">Registration</a>
  </aside>
  <main>
    <section class="hero">
      <div class="container hero-grid">
        <div class="hero-left">
          <div class="hero-intro">
            <h1 class="hero-title">
              <span class="hero-title-accent">Educational</span>
              <span class="hero-title-dark">Language</span>
              <span class="hero-title-dark">Courses</span>
            </h1>
          </div>
        </div>
        <div class="hero-card">
          <img src="images/hero.jpg" alt="Main image of the homepage">
        </div>
      </div>
    </section>
    <section class="section">
      <div class="container">
        <h2 class="section-title">Popular Courses</h2>
        <p class="section-subtitle">Perfect for your first try.</p>
        <div class="grid-3" style="margin-top: 20px;">
          <article class="card">
            <img class="card-image" src="images/english-course.jpg" alt="English course">
            <div class="tag">English</div>
            <h3>English</h3>
            <p>For study, work, travel, and confident communication.</p>
          </article>
          <article class="card">
            <img class="card-image" src="images/spanish-course.jpg" alt="Spanish course">
            <div class="tag">Español</div>
            <h3>Spanish</h3>
            <p>From zero to conversational level with a focus on practice.</p>
          </article>
          <article class="card">
            <img class="card-image" src="images/german-course.jpg" alt="German course">
            <div class="tag">Deutsch</div>
            <h3>German</h3>
            <p>Suitable for relocation, study, and exam preparation.</p>
          </article>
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