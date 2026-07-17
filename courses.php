<?php
require_once 'php/db.php';

$database = new Database();
$connection = $database->getConnection();

$sql = "SELECT * FROM CourseCards ORDER BY ID DESC";
$statement = $connection->prepare($sql);
$statement->execute();

$courses = $statement->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Courses — Quasar</title>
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
    <a href="courses.php" class="active">Courses</a>
    <a href="news.php">News</a>
    <a href="faq.php">FAQ</a>
    <a href="contacts.php">Contacts</a>
    <a href="about.php">About Us</a>
    <a href="register.php">Registration</a>
  </aside>

  <main>
    <section class="page-title">
      <div class="container">
        <div class="breadcrumbs">Home / Courses</div>
        <h1>Course Catalog</h1>
        <p class="section-subtitle">A detailed catalog of languages, levels, and learning formats.</p>
      </div>
    </section>

    <section class="section">
      <div class="container grid-3">
  <?php foreach ($courses as $course): ?>
    <article class="card">
      <img class="card-image" src="course_images/<?= htmlspecialchars($course['Image']) ?>" alt="<?= htmlspecialchars($course['Language']) ?> course">
      <div class="tag"><?= htmlspecialchars($course['Level']) ?></div>
      <h3><?= htmlspecialchars($course['Language']) ?></h3>
      <p><?= htmlspecialchars($course['Description']) ?></p>

      <div class="course-list">
        <div class="course-item">
          <div>
            <strong><?= htmlspecialchars($course['Course1Name']) ?></strong>
            <div class="course-meta">
              <?= htmlspecialchars($course['Course1Duration']) ?> • <?= htmlspecialchars($course['Course1Type']) ?>
            </div>
          </div>
          <div class="price">€<?= (int)$course['Course1Price'] ?></div>
        </div>

        <div class="course-item">
          <div>
            <strong><?= htmlspecialchars($course['Course2Name']) ?></strong>
            <div class="course-meta">
              <?= htmlspecialchars($course['Course2Duration']) ?> • <?= htmlspecialchars($course['Course2Type']) ?>
            </div>
          </div>
          <div class="price">€<?= (int)$course['Course2Price'] ?></div>
        </div>

        <a href="purchase.php" class="btn-enroll">Enroll Now</a>
      </div>
    </article>
  <?php endforeach; ?>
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
  <div id="notification" class="notification">
    Purchase completed successfully! Study materials have been sent to your e-mail.
</div>
<?php if(isset($_GET["purchase"])): ?>

<script>

const notification = document.getElementById("notification");

notification.classList.add("show");

setTimeout(() => {

    notification.classList.remove("show");

},3000);

</script>

<?php endif; ?>

<?php if(isset($_GET["register"])): ?>

<script>

alert("Please register or log in before purchasing a course.");

</script>

<?php endif; ?>
</body>
</html>