<?php
require 'auth.php';
require_role(['admin']);
require 'db.php';

$pending = $pdo->query("SELECT COUNT(*) FROM events WHERE status = 'pending'")->fetchColumn();
$users   = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$events  = $pdo->query("SELECT COUNT(*) FROM events")->fetchColumn();
$regs    = $pdo->query("SELECT COUNT(*) FROM registrations WHERE status <> 'cancelled'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <script>
  (function () {
    var saved = localStorage.getItem('theme');
    var prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    document.documentElement.setAttribute('data-bs-theme', saved || (prefersDark ? 'dark' : 'light'));
  })();
</script>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>CampusPulse - Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="style.css" rel="stylesheet">
  <script src="theme.js"></script>
</head>

<body>

  <header class="bg-dark bg-gradient text-white text-center py-4">
    <div class="container">
      <h1 class="display-5 fw-bold">CampusPulse</h1>
      <p class="lead fst-italic mb-2">Your Campus, Your Events!</p>
      <span class="me-2">Signed in as <?= htmlspecialchars($_SESSION['full_name']) ?></span>
      <a href="Homepage.php" class="btn btn-outline-light btn-sm">Homepage</a>
      <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
    </div>
  </header>

  <main class="container my-5">

    <h2>Admin Dashboard</h2>
    <p class="text-muted">Keep the campus running smoothly.</p>

    <h3 class="mt-4 mb-3">Platform Numbers</h3>
    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-3 mb-5">
      <div class="col">
        <div class="card text-center shadow-sm h-100">
          <div class="card-body">
            <p class="display-5 fw-bold text-warning mb-1"><?= (int)$pending ?></p>
            <p class="text-muted mb-0">Events Waiting for Approval</p>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card text-center shadow-sm h-100">
          <div class="card-body">
            <p class="display-5 fw-bold text-primary mb-1"><?= number_format((int)$users) ?></p>
            <p class="text-muted mb-0">Total Users</p>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card text-center shadow-sm h-100">
          <div class="card-body">
            <p class="display-5 fw-bold text-success mb-1"><?= number_format((int)$events) ?></p>
            <p class="text-muted mb-0">Total Events</p>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card text-center shadow-sm h-100">
          <div class="card-body">
            <p class="display-5 fw-bold text-danger mb-1"><?= number_format((int)$regs) ?></p>
            <p class="text-muted mb-0">Total Registrations</p>
          </div>
        </div>
      </div>
    </div>

    <h3 class="mb-3">What do you want to do?</h3>
    <div class="row g-3">
      <div class="col-md-4">
        <a href="Approveevents.php" class="btn btn-primary btn-lg w-100">Approve Events</a>
      </div>
      <div class="col-md-4">
        <a href="Manageusers.php" class="btn btn-outline-primary btn-lg w-100">Manage Users</a>
      </div>
      <div class="col-md-4">
        <a href="Reports.php" class="btn btn-outline-primary btn-lg w-100">Reports</a>
      </div>
    </div>

  </main>

  <footer class="bg-dark text-white text-center py-3">
    <p class="mb-0"><em>Explore. Participate. Connect.</em></p>
  </footer>
  <script>
  const btn = document.getElementById('theme-toggle');
  const root = document.documentElement;

  function render() {
    const dark = root.getAttribute('data-bs-theme') === 'dark';
    btn.textContent = dark ? '☀️ Light' : '🌙 Dark';
  }

  btn.addEventListener('click', () => {
    const next = root.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
    root.setAttribute('data-bs-theme', next);
    localStorage.setItem('theme', next);
    render();
  });

  render();
</script>

</body>

</html>