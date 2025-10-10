<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
  header("Location: ../login.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>SevaConnect – Admin</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <link rel="stylesheet" href="../style.css" />
</head>

<body>
  <header>
    <div style="display:flex; justify-content:space-between; align-items:center;">
      <div>
        <h1>SevaConnect</h1>
        <small>Admin Dashboard</small>
      </div>
      <div style="display:flex; align-items:center; gap:12px;">
        <div id="clock"></div>
        <a href="../logout.php" class="btn btn-danger btn-sm">Logout</a>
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


  <!-- Manage Event modal -->
  <div class="modal fade" id="eventModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Manage Event</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <form id="eventForm">
            <input type="hidden" name="action" id="formAction" value="add">
            <input type="hidden" name="event_id" id="eventId">

            <div class="row mb-2">
              <div class="col-md-6">
                <label>Event Name</label>
                <input type="text" class="form-control" id="eventName" name="event_name" required>
              </div>
              <div class="col-md-6">
                <label>Organiser</label>
                <input type="text" class="form-control" id="organiserName" name="organiser_name" required>
              </div>
            </div>

            <div class="row mb-2">
              <div class="col-md-6">
                <label>Category</label>
                <input type="text" class="form-control" id="category" name="category">
              </div>
              <div class="col-md-6">
                <label>Event Type</label>
                <input type="text" class="form-control" id="eventType" name="event_type">
              </div>
            </div>

            <div class="mb-2">
              <label>Location</label>
              <input type="text" class="form-control" id="location" name="location">
            </div>

            <div class="mb-2">
              <label>Description</label>
              <textarea class="form-control" id="description" name="description" rows="3"></textarea>
            </div>

            <div class="row mt-2">
              <div class="col-md-6">
                <label>Start Date</label>
                <input type="date" class="form-control" id="startDate" name="start_date" required>
              </div>
              <div class="col-md-6">
                <label>End Date</label>
                <input type="date" class="form-control" id="endDate" name="end_date" required>
              </div>
            </div>

            <div class="row mt-2">
              <div class="col-md-6">
                <label>Start Time</label>
                <input type="time" class="form-control" id="startTime" name="start_time">
              </div>
              <div class="col-md-6">
                <label>End Time</label>
                <input type="time" class="form-control" id="endTime" name="end_time">
              </div>
            </div>

            <div class="d-flex justify-content-between mt-3">
              <button type="submit" class="btn btn-success">Save</button>
              <button type="button" id="deleteEventBtn" class="btn btn-danger" style="display:none;">Delete</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <div class="toast-container position-fixed top-0 end-0 p-3" id="toastContainer"></div>

  <script src="calender.js"></script>

  <script>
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

    function updateClock() {
      document.getElementById('clock').textContent = new Date().toLocaleTimeString();
    }
    setInterval(updateClock, 1000);
    updateClock();
  </script>
</body>

</html>