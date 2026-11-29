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
  <title>CampusPulse - My Registrations</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="style.css" rel="stylesheet"><script src="theme.js"></script>
</head>

<body>

  <header class="bg-primary bg-gradient text-white text-center py-4">
    <div class="container">
      <h1 class="display-5 fw-bold">CampusPulse</h1>
      <p class="lead fst-italic">Your Campus, Your Events!</p>
      <a href="StudentDashboard.php" class="btn btn-outline-light btn-sm">Back to Student Dashboard</a>
    </div>
  </header>

  <main class="container my-5">

    <h2>My Registrations</h2>
    <p class="text-muted">Every event you signed up for, in one place.</p>

    <h3 class="mt-4">Coming Up</h3>
    <div class="table-responsive">
      <table class="table table-bordered table-striped align-middle bg-white">
        <thead class="table-dark">
          <tr>
            <th>Event</th>
            <th>Date</th>
            <th>Time</th>
            <th>Place</th>
            <th>Status</th>
            <th>Change of Plans?</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>Web Development Workshop</td>
            <td>Nov 2</td>
            <td>10:00 AM</td>
            <td>Building B, Lab 204</td>
            <td><span class="badge text-bg-primary">Registered</span></td>
            <td><button type="button" class="btn btn-outline-danger btn-sm">Cancel</button></td>
          </tr>
          <tr>
            <td>Meta Hacker</td>
            <td>Nov 8</td>
            <td>9:00 AM</td>
            <td>Business Cafeteria</td>
            <td><span class="badge text-bg-primary">Registered</span></td>
            <td><button type="button" class="btn btn-outline-danger btn-sm">Cancel</button></td>
          </tr>
          <tr>
            <td>Career Day Seminar</td>
            <td>Nov 15</td>
            <td>1:00 PM</td>
            <td>Conference Hall</td>
            <td><span class="badge text-bg-primary">Registered</span></td>
            <td><button type="button" class="btn btn-outline-danger btn-sm">Cancel</button></td>
          </tr>
        </tbody>
      </table>
    </div>

    <h3 class="mt-5">Already Happened</h3>
    <div class="table-responsive">
      <table class="table table-bordered table-striped align-middle bg-white">
        <thead class="table-dark">
          <tr>
            <th>Event</th>
            <th>Date</th>
            <th>Place</th>
            <th>Result</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>Freshers Welcome Party</td>
            <td>Sep 20</td>
            <td>Open Theater</td>
            <td><span class="badge text-bg-success">Attended</span></td>
          </tr>
          <tr>
            <td>Intro to Python Workshop</td>
            <td>Oct 10</td>
            <td>Building B, Lab 101</td>
            <td><span class="badge text-bg-success">Attended</span></td>
          </tr>
          <tr>
            <td>Charity Football Match</td>
            <td>Oct 18</td>
            <td>Main Stadium</td>
            <td><span class="badge text-bg-secondary">Missed</span></td>
          </tr>
        </tbody>
      </table>
    </div>

    <div class="alert alert-info mt-4">Tip: cancel early so someone else can take your seat.</div>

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