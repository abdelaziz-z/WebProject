<?php
session_start();
require 'db.php';

$eid = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("
    SELECT e.*, u.full_name AS organizer_name,
           (SELECT COUNT(*) FROM registrations r
            WHERE r.event_id = e.event_id AND r.status <> 'cancelled') AS taken
    FROM events e
    JOIN users u ON u.user_id = e.organizer_id
    WHERE e.event_id = ? AND e.status = 'approved'");
$stmt->execute([$eid]);
$event = $stmt->fetch();


$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$isStudent = isset($_SESSION['user_id']) && ($_SESSION['role'] ?? '') === 'student';
$myReg = null;

if ($event && $isStudent) {
    $r = $pdo->prepare("SELECT * FROM registrations WHERE event_id = ? AND student_id = ?");
    $r->execute([$eid, $_SESSION['user_id']]);
    $myReg = $r->fetch();
}

if ($event) {
    $left = $event['seats'] - $event['taken'];
    $isPast = $event['event_date'] < date('Y-m-d');
}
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
  <title>CampusPulse - <?= $event ? htmlspecialchars($event['title']) : 'Event not found' ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="style.css" rel="stylesheet"><script src="theme.js"></script>
</head>

<body>

  <nav class="navbar navbar-expand navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand fw-bold" href="Homepage.php">CampusPulse</a>
      <ul class="navbar-nav ms-auto flex-wrap">
        <li class="nav-item"><a class="nav-link" href="Homepage.php">Home</a></li>
        <li class="nav-item"><a class="nav-link active" href="events.php">All Events</a></li>
        <li class="nav-item"><a class="nav-link" href="AboutUs.php">About Us</a></li>
        <li class="nav-item"><a class="nav-link" href="ContactUs.php">Contact Us</a></li>
        <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li><li class="nav-item ms-2"><button type="button" class="btn btn-outline-light btn-sm" data-theme-toggle></button></li>
      </ul>
    </div>
  </nav>

  <main class="container my-5">

    <?php if (!$event): ?>

      <div class="alert alert-warning">This event does not exist or is not available.</div>
      <a href="events.php" class="btn btn-dark">&laquo; Back to all events</a>

    <?php else: ?>

      <a href="events.php" class="btn btn-outline-secondary btn-sm mb-3">&laquo; All events</a>

      <?php if ($flash): ?>
        <div class="alert alert-<?= htmlspecialchars($flash['type']) ?>"><?= htmlspecialchars($flash['text']) ?></div>
      <?php endif; ?>

      <div class="row g-4">

        <div class="col-lg-8">
          <div class="card shadow border-0">
            <div class="card-body p-4">
              <span class="badge text-bg-secondary mb-2"><?= htmlspecialchars(ucfirst($event['category'])) ?></span>
              <h1 class="h2"><?= htmlspecialchars($event['title']) ?></h1>
              <p class="text-muted">Organized by <?= htmlspecialchars($event['organizer_name']) ?></p>
              <hr>
              <p><?= nl2br(htmlspecialchars($event['description'])) ?></p>
            </div>
          </div>
        </div>

        <div class="col-lg-4">
          <div class="card shadow-sm">
            <ul class="list-group list-group-flush">
              <li class="list-group-item"><b>Date:</b> <?= date('D, M j, Y', strtotime($event['event_date'])) ?></li>
              <li class="list-group-item"><b>Time:</b> <?= date('g:i A', strtotime($event['event_time'])) ?></li>
              <li class="list-group-item"><b>Place:</b> <?= htmlspecialchars($event['place']) ?></li>
              <li class="list-group-item">
                <b>Seats:</b>
                <?= $left > 0 ? "$left of " . (int)$event['seats'] . " left" : "Full" ?>
              </li>
            </ul>

            <div class="card-body">
              <?php if ($isPast): ?>

                <div class="alert alert-secondary mb-0">This event has already happened.</div>

              <?php elseif (!isset($_SESSION['user_id'])): ?>

                <a href="login.php" class="btn btn-primary w-100">Log in to register</a>

              <?php elseif (!$isStudent): ?>

                <div class="alert alert-info mb-0">Only students can register for events.</div>

              <?php elseif ($myReg && $myReg['status'] === 'registered'): ?>

                <div class="alert alert-success">You are registered for this event.</div>
                <form action="register-event.php" method="post"
                      onsubmit="return confirm('Cancel your registration?');">
                  <input type="hidden" name="event_id" value="<?= (int)$event['event_id'] ?>">
                  <input type="hidden" name="action" value="cancel">
                  <button type="submit" class="btn btn-outline-danger w-100">Cancel registration</button>
                </form>

              <?php elseif ($myReg && in_array($myReg['status'], ['attended', 'missed'])): ?>

                <div class="alert alert-secondary mb-0">Your attendance was already recorded.</div>

              <?php elseif ($left <= 0): ?>

                <div class="alert alert-danger mb-0">Sorry, this event is full.</div>

              <?php else: ?>

                <form action="register-event.php" method="post">
                  <input type="hidden" name="event_id" value="<?= (int)$event['event_id'] ?>">
                  <input type="hidden" name="action" value="register">

                  <?php if ($event['category'] === 'competition'): ?>
                    <div class="mb-3">
                      <label for="team_name" class="form-label fw-bold">Team name:</label>
                      <input type="text" id="team_name" name="team_name" maxlength="100" class="form-control" required>
                    </div>
                  <?php endif; ?>

                  <button type="submit" class="btn btn-primary w-100">Register</button>
                </form>
                <?php if ($myReg && $myReg['status'] === 'cancelled'): ?>
                  <p class="text-muted small mt-2 mb-0">You cancelled before. You can register again.</p>
                <?php endif; ?>

              <?php endif; ?>
            </div>
          </div>
        </div>

      </div>

    <?php endif; ?>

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