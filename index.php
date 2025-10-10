<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
  header("Location: login.php");
  exit;
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>SevaConnect – Upcoming Events</title>

  <!-- Bootstrap + jQuery (CDNs) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <link rel="stylesheet" href="style.css" />
</head>

<body>
  <header>
    <div style="display:flex; justify-content:space-between; align-items:center;">
      <div>
        <h1>SevaConnect</h1>

        <small>Connecting Communities Through Service</small>
      </div>
      <div style="display:flex; align-items:center; gap:12px;">
        <div id="clock"></div>
        <div>
          <span>Welcome, <?= htmlspecialchars($_SESSION['name']); ?></span>
          <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>
        <button id="themeToggle" class="btn btn-outline-light btn-sm">🌙 Dark</button>
      </div>
    </div>
  </header>


  <main class="container my-4">
    <div class="calendar-wrapper text-center">
      <div class="calendar-header d-flex justify-content-center align-items-center gap-3 mb-3 flex-wrap">
        <button class="btn btn-warning" onclick="changeMonth(-1)">← Previous</button>
        <h2 id="monthYear" class="m-0"></h2>
        <button class="btn btn-warning" onclick="changeMonth(1)">Next →</button>
      </div>

      <div class="calendar">
        <div class="calender-grid" id="calender"></div>
      </div>
    </div>
  </main>

  <!-- Event details modal -->
  <div class="modal fade" id="eventModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title">Event Details</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body" id="eventDetails"></div>
      </div>
    </div>
  </div>

  <script src="calenderView.js"></script>

  <script>
    // theme toggle (works for both public and admin)
    const themeToggle = document.getElementById('themeToggle');
    const prefersDark = localStorage.getItem('theme') === 'dark';
    if (prefersDark) document.body.classList.add('dark-mode');
    updateThemeButton();
    themeToggle.addEventListener('click', () => {
      document.body.classList.toggle('dark-mode');
      localStorage.setItem('theme', document.body.classList.contains('dark-mode') ? 'dark' : 'light');
      updateThemeButton();
    });

    function updateThemeButton() {
      if (document.body.classList.contains('dark-mode')) {
        themeToggle.textContent = '☀️ Light';
        themeToggle.classList.remove('btn-outline-light');
        themeToggle.classList.add('btn-outline-warning');
      } else {
        themeToggle.textContent = '🌙 Dark';
        themeToggle.classList.remove('btn-outline-warning');
        themeToggle.classList.add('btn-outline-light');
      }
    }

    // clock
    function updateClock() {
      document.getElementById('clock').textContent = new Date().toLocaleTimeString();
    }
    setInterval(updateClock, 1000);
    updateClock();
  </script>
</body>

</html>