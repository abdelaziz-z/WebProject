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
  <title>CampusPulse - Reports</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="style.css" rel="stylesheet"><script src="theme.js"></script>
</head>

<body>

  <header class="bg-dark bg-gradient text-white text-center py-4">
    <div class="container">
      <h1 class="display-5 fw-bold">CampusPulse</h1>
      <p class="lead fst-italic">Your Campus, Your Events!</p>
      <a href="AdminDashboard.php" class="btn btn-outline-light btn-sm">&laquo; Back to Admin Dashboard</a>
    </div>
  </header>

  <main class="container my-5">

    <h2>Reports</h2>
    <p class="text-muted">A quick look at how campus life is going.</p>

    <h3 class="mt-4 mb-3">Platform Summary</h3>
    <div class="row row-cols-2 row-cols-md-5 g-3 mb-5">
      <div class="col">
        <div class="card text-center shadow-sm h-100">
          <div class="card-body">
            <p class="display-6 fw-bold text-primary mb-1">238</p>
            <p class="text-muted mb-0">Students</p>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card text-center shadow-sm h-100">
          <div class="card-body">
            <p class="display-6 fw-bold text-success mb-1">12</p>
            <p class="text-muted mb-0">Organizers</p>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card text-center shadow-sm h-100">
          <div class="card-body">
            <p class="display-6 fw-bold text-warning mb-1">24</p>
            <p class="text-muted mb-0">Events Published</p>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card text-center shadow-sm h-100">
          <div class="card-body">
            <p class="display-6 fw-bold text-danger mb-1">1,200</p>
            <p class="text-muted mb-0">Total Registrations</p>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card text-center shadow-sm h-100">
          <div class="card-body">
            <p class="display-6 fw-bold text-info mb-1">930</p>
            <p class="text-muted mb-0">Students Who Showed Up</p>
          </div>
        </div>
      </div>
    </div>

    <h3 class="mb-3">Events by Category</h3>
    <div class="table-responsive mb-5">
      <table class="table table-bordered table-striped align-middle bg-white">
        <thead class="table-dark">
          <tr>
            <th>Category</th>
            <th>Events</th>
            <th>Registrations</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>Workshop</td>
            <td>8</td>
            <td>360</td>
          </tr>
          <tr>
            <td>Competition</td>
            <td>4</td>
            <td>340</td>
          </tr>
          <tr>
            <td>Seminar</td>
            <td>5</td>
            <td>280</td>
          </tr>
          <tr>
            <td>Social Event</td>
            <td>4</td>
            <td>150</td>
          </tr>
          <tr>
            <td>Sports</td>
            <td>3</td>
            <td>70</td>
          </tr>
        </tbody>
      </table>
    </div>

    <h3 class="mb-3">Most Popular Events</h3>
    <div class="table-responsive">
      <table class="table table-bordered table-striped align-middle bg-white">
        <thead class="table-dark">
          <tr>
            <th>Rank</th>
            <th>Event</th>
            <th>Organizer</th>
            <th>Registered</th>
            <th>Attended</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>1</td>
            <td>Meta Hacker</td>
            <td>SLOPE CLUB</td>
            <td>180</td>
            <td>150</td>
          </tr>
          <tr>
            <td>2</td>
            <td>Career Day Seminar</td>
            <td>AAST Student Affairs Office</td>
            <td>160</td>
            <td>120</td>
          </tr>
          <tr>
            <td>3</td>
            <td>Web Development Workshop</td>
            <td>Computer Science Club</td>
            <td>110</td>
            <td>95</td>
          </tr>
        </tbody>
      </table>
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