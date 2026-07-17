<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>News — Quasar</title>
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
    <a href="news.php" class="active">News</a>
    <a href="faq.php">FAQ</a>
    <a href="contacts.php">Contacts</a>
    <a href="about.php">About Us</a>
    <a href="register.php">Registration</a>
  </aside>

  <main>
    <section class="page-title">
      <div class="container">
        <div class="breadcrumbs">Home / News</div>
        <h1>Latest news from the world of education</h1>
        <p class="section-subtitle">Stay updated with the latest developments in language education.</p>
      </div>
    </section>

    <section class="section">
      <h2 class="sr-only">News</h2>

      <div class="container news-grid">
        <article class="news-card">
          <img src="images/news-1.jpg" alt="Education news">
          <div class="content">
            <div class="date">14 June 2026</div>
            <h3>New approaches to language learning</h3>
            <p>Interactive platforms and short lessons are becoming increasingly popular among students.</p>
            <a href="news-fame.php" class="btn-news">
    Read article
</a>
          </div>
        </article>

        <article class="news-card">
          <img src="images/news-2.jpg" alt="Education news">
          <div class="content">
            <div class="date">18 June 2026</div>
            <h3>Growing demand for online courses</h3>
            <p>Students are increasingly choosing a blended format: offline classes plus a home platform.</p>
            <a href="news-courses.php" class="btn-news">
    Read article
</a>
          </div>
        </article>

        <article class="news-card">
          <img src="images/news-3.jpg" alt="Education news">
          <div class="content">
            <div class="date">12 June 2026</div>
            <h3>Education and AI</h3>
            <p>Teachers are increasingly using AI to prepare assignments and review progress.</p>
            <a href="news-ai.php" class="btn-news">
    Read article
</a>
          </div>
        </article>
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
