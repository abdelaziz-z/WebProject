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
  <title>CampusPulse - Registrations and Attendance</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="style.css" rel="stylesheet"><script src="theme.js"></script>
</head>

<body>

  <header class="bg-primary bg-gradient text-white text-center py-4">
    <div class="container">
      <h1 class="display-5 fw-bold">CampusPulse</h1>
      <p class="lead fst-italic">Your Campus, Your Events!</p>
      <a href="OrganizerDashboard.php" class="btn btn-outline-light btn-sm">Back to Organizer Dashboard</a>
    </div>
  </header>

  <main class="container my-5">

    <h2>Registrations &amp; Attendance</h2>
    <p class="text-muted">See who signed up and mark who actually showed up.</p>

    <div class="card shadow-sm mb-4">
      <div class="card-body">
        <form action="RegistrationsAttendance.php" method="get" class="row g-2 align-items-end">
          <div class="col-md-6">
            <label for="event" class="form-label fw-bold">Choose an event:</label>
            <select id="event" name="event" class="form-select">
              <option value="1">Web Development Workshop</option>
              <option value="2" selected>Meta Hacker</option>
              <option value="3">Career Day Seminar</option>
            </select>
          </div>
          <div class="col-md-3">
            <button type="submit" class="btn btn-primary">Show</button>
          </div>
        </form>
      </div>
    </div>

    <h3 class="mb-3">Meta Hacker</h3>
    <div class="row row-cols-1 row-cols-md-3 g-3 mb-5">
      <div class="col">
        <div class="card text-center shadow-sm h-100">
          <div class="card-body">
            <p class="display-6 fw-bold text-primary mb-1">100</p>
            <p class="text-muted mb-0">Seats</p>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card text-center shadow-sm h-100">
          <div class="card-body">
            <p class="display-6 fw-bold text-success mb-1">58</p>
            <p class="text-muted mb-0">Registered</p>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card text-center shadow-sm h-100">
          <div class="card-body">
            <p class="display-6 fw-bold text-warning mb-1">42</p>
            <p class="text-muted mb-0">Seats Left</p>
          </div>
        </div>
      </div>
    </div>

    <h3 class="mb-3">Students Registered</h3>
    <form action="RegistrationsAttendance.php" method="post">
      <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle bg-white">
          <thead class="table-dark">
            <tr>
              <th>Student ID</th>
              <th>Full Name</th>
              <th>Email</th>
              <th>Registered On</th>
              <th class="text-center">Showed Up?</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>20231001</td>
              <td>Ahmed Hassan</td>
              <td>ahmed@student.edu</td>
              <td>Oct 20</td>
              <td class="text-center"><input type="checkbox" class="form-check-input" name="present[]" value="20231001">
              </td>
            </tr>
            <tr>
              <td>20231002</td>
              <td>Sara Ali</td>
              <td>sara@student.edu</td>
              <td>Oct 21</td>
              <td class="text-center"><input type="checkbox" class="form-check-input" name="present[]" value="20231002">
              </td>
            </tr>
            <tr>
              <td>20231004</td>
              <td>Mona Adel</td>
              <td>mona@student.edu</td>
              <td>Oct 22</td>
              <td class="text-center"><input type="checkbox" class="form-check-input" name="present[]" value="20231004">
              </td>
            </tr>
            <tr>
              <td>20231007</td>
              <td>Youssef Samir</td>
              <td>youssef@student.edu</td>
              <td>Oct 23</td>
              <td class="text-center"><input type="checkbox" class="form-check-input" name="present[]" value="20231007">
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <button type="submit" class="btn btn-success">Save Attendance</button>
    </form>

    <div class="alert alert-info mt-4">
      Tip: tick the box when the student arrives at the event, then press Save Attendance at the end.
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