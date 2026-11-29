<?php
require 'auth.php';
require_role(['organizer']);
require 'db.php';

$uid = $_SESSION['user_id'];
$msg = $err = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $eid = (int)($_POST['event_id'] ?? 0);

    // the event must exist AND belong to this organizer
    $stmt = $pdo->prepare("SELECT * FROM events WHERE event_id = ? AND organizer_id = ?");
    $stmt->execute([$eid, $uid]);
    $event = $stmt->fetch();

    if (!$event) {
        $err = "Event not found or it is not yours.";
    } elseif ($action === 'delete') {
        $pdo->prepare("DELETE FROM events WHERE event_id = ?")->execute([$eid]);
        $msg = "Event deleted.";
    } elseif ($action === 'save') {
        $title = trim($_POST['title'] ?? '');
        $date  = trim($_POST['event_date'] ?? '');
        $time  = trim($_POST['event_time'] ?? '');
        $place = trim($_POST['place'] ?? '');
        $seats = $_POST['seats'] ?? '';

        $d = DateTime::createFromFormat('Y-m-d', $date);
        $dateOk = $d && $d->format('Y-m-d') === $date;
        $timeOk = preg_match('/^([01]\d|2[0-3]):[0-5]\d(:[0-5]\d)?$/', $time);

        $taken = $pdo->prepare("SELECT COUNT(*) FROM registrations WHERE event_id = ? AND status <> 'cancelled'");
        $taken->execute([$eid]);
        $taken = (int)$taken->fetchColumn();

        if ($title === '' || $place === '') {
            $err = "Title and place cannot be empty.";
        } elseif (strlen($title) > 150 || strlen($place) > 150) {
            $err = "Title and place must be 150 characters or less.";
        } elseif (!$dateOk) {
            $err = "That date is not valid.";
        } elseif ($date !== $event['event_date'] && $date < date('Y-m-d')) {
            $err = "You cannot move an event to a past date.";
        } elseif (!$timeOk) {
            $err = "That time is not valid.";
        } elseif (filter_var($seats, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) === false) {
            $err = "Seats must be a whole number of at least 1.";
        } elseif ((int)$seats < $taken) {
            $err = "You cannot set seats below $taken, because $taken students are already registered.";
        } else {
            $upd = $pdo->prepare("UPDATE events SET title = ?, event_date = ?, event_time = ?, place = ?, seats = ?
                                  WHERE event_id = ? AND organizer_id = ?");
            $upd->execute([$title, $date, $time, $place, (int)$seats, $eid, $uid]);
            $msg = "Event updated.";
        }
    }
}

// load this organizer's events (after any change)
$stmt = $pdo->prepare("SELECT e.*,
        (SELECT COUNT(*) FROM registrations r WHERE r.event_id = e.event_id AND r.status <> 'cancelled') AS taken
        FROM events e WHERE e.organizer_id = ? ORDER BY e.event_date");
$stmt->execute([$uid]);
$events = $stmt->fetchAll();

$badge = ['approved' => 'success', 'pending' => 'warning', 'rejected' => 'danger'];
$label = ['approved' => 'Approved', 'pending' => 'Waiting for approval', 'rejected' => 'Rejected'];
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
  <script src="theme.js"></script>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>CampusPulse - Manage Events</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="style.css" rel="stylesheet"><script src="theme.js"></script>
</head>

<body>

  <header class="bg-primary bg-gradient text-white text-center py-4">
    <div class="container">
      <h1 class="display-5 fw-bold">CampusPulse</h1>
      <p class="lead fst-italic">Your Campus, Your Events!</p>
      <a href="Organizerdashboard.php" class="btn btn-outline-light btn-sm">Back to Organizer Dashboard</a>
    </div>
  </header>

  <main class="container my-5">

    <h2>Manage Events</h2>
    <p class="text-muted">Spot a mistake? Change it right in the table and press Save.</p>

    <?php if ($err): ?><div class="alert alert-danger"><?= htmlspecialchars($err) ?></div><?php endif; ?>
    <?php if ($msg): ?><div class="alert alert-success"><?= htmlspecialchars($msg) ?></div><?php endif; ?>

    <div class="table-responsive">
      <table class="table table-bordered align-middle bg-white">
        <thead class="table-dark">
          <tr>
            <th>Event</th>
            <th>Date</th>
            <th>Time</th>
            <th>Place</th>
            <th>Seats</th>
            <th>Registered</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!$events): ?>
            <tr><td colspan="8" class="text-center text-muted">You have no events yet.</td></tr>
          <?php endif; ?>

          <?php foreach ($events as $e): $f = 'f' . $e['event_id']; ?>
          <tr>
            <td><input type="text" form="<?= $f ?>" name="title" maxlength="150" value="<?= htmlspecialchars($e['title']) ?>" class="form-control form-control-sm" required></td>
            <td><input type="date" form="<?= $f ?>" name="event_date" value="<?= htmlspecialchars($e['event_date']) ?>" class="form-control form-control-sm" required></td>
            <td><input type="time" form="<?= $f ?>" name="event_time" value="<?= htmlspecialchars(substr($e['event_time'], 0, 5)) ?>" class="form-control form-control-sm" required></td>
            <td><input type="text" form="<?= $f ?>" name="place" maxlength="150" value="<?= htmlspecialchars($e['place']) ?>" class="form-control form-control-sm" required></td>
            <td><input type="number" form="<?= $f ?>" name="seats" min="1" value="<?= (int)$e['seats'] ?>" class="form-control form-control-sm" required></td>
            <td><?= (int)$e['taken'] ?></td>
            <td><span class="badge text-bg-<?= $badge[$e['status']] ?>"><?= $label[$e['status']] ?></span></td>
            <td>
              <form id="<?= $f ?>" method="post" action="Manageevents.php" class="d-inline">
                <input type="hidden" name="event_id" value="<?= (int)$e['event_id'] ?>">
                <button type="submit" name="action" value="save" class="btn btn-success btn-sm">Save</button>
                <button type="submit" name="action" value="delete" class="btn btn-danger btn-sm"
                        formnovalidate
                        onclick="return confirm('Delete this event and all its registrations?');">Delete</button>
              </form>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <div class="alert alert-warning mt-4">
      Careful: deleting an event also cancels every registration for it.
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