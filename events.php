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
  <title>CampusPulse - All Events</title>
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
        <li class="nav-item"><a class="nav-link" href="AboutUs.php">About</a></li>
        <li class="nav-item"><a class="nav-link" href="ContactUs.php">Contact</a></li>
        <li class="nav-item"><a class="nav-link" href="login.php">Logout</a></li>
      </ul>
    </div>
  </nav>

  <header class="bg-primary bg-gradient text-white text-center py-4">
    <div class="container">
      <h1 class="display-5 fw-bold">CampusPulse</h1>
      <p class="lead fst-italic mb-0">Your Campus, Your Events!</p>
    </div>
  </header>

  <main class="container my-5">

    <h2>Search by category</h2>
    <p class="text-muted">Find something that fits your week.</p>

    <div class="card shadow-sm mb-5">
      <div class="card-body">
        <form action="events.php" method="get" class="row g-3 align-items-end">

          <div class="col-md-4">
            <label for="category" class="form-label fw-bold">Category:</label>
            <select id="category" name="category" class="form-select">
              <option value="">All Categories</option>
              <option value="workshop">Workshops</option>
              <option value="seminar">Seminars</option>
              <option value="competition">Competitions</option>
              <option value="social">Social Events</option>
              <option value="sports">Sports</option>
            </select>
          </div>

          <div class="col-md-4">
            <label for="date" class="form-label fw-bold">Date:</label>
            <input type="date" id="date" name="date" class="form-control">
          </div>

          <div class="col-md-4">
            <button type="submit" class="btn btn-primary">Search</button>
            <button type="reset" class="btn btn-outline-secondary">Clear</button>
          </div>

        </form>
      </div>
    </div>

    <h2 class="mb-4">All Events</h2>

    <div class="row g-4">

      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm">
          <div class="card-body">
            <h3 class="h5 card-title">Web Development Workshop</h3>
            <p class="mb-1"><b>Category:</b> Workshop</p>
            <p class="mb-1"><b>Date:</b> Nov 2</p>
            <p class="mb-1"><b>Time:</b> 10:00 AM</p>
            <p class="mb-1"><b>Place:</b> Building B, Lab 204</p>
            <p class="mb-0"><b>Organizer:</b> Computer Science Club</p>
          </div>
          <div class="card-footer bg-white border-0 pb-3">
            <a href="event-details.php?id=1" class="btn btn-outline-primary btn-sm">Details</a>
            <a href="register-event.php?id=1" class="btn btn-primary btn-sm">Register</a>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm">
          <div class="card-body">
            <h3 class="h5 card-title">Meta Hacker</h3>
            <p class="mb-1"><b>Category:</b> Competition</p>
            <p class="mb-1"><b>Date:</b> Nov 8</p>
            <p class="mb-1"><b>Time:</b> 9:00 AM</p>
            <p class="mb-1"><b>Place:</b> CS BUILDING</p>
            <p class="mb-0"><b>Organizer:</b> SLOPE CLUB</p>
          </div>
          <div class="card-footer bg-white border-0 pb-3">
            <a href="event-details.php?id=2" class="btn btn-outline-primary btn-sm">Details</a>
            <a href="register-event.php?id=2" class="btn btn-primary btn-sm">Register</a>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm">
          <div class="card-body">
            <h3 class="h5 card-title">Career Day Seminar</h3>
            <p class="mb-1"><b>Category:</b> Seminar</p>
            <p class="mb-1"><b>Date:</b> Nov 15</p>
            <p class="mb-1"><b>Time:</b> 1:00 PM</p>
            <p class="mb-1"><b>Place:</b> Conference Hall</p>
            <p class="mb-0"><b>Organizer:</b> AAST Student Affairs Office</p>
          </div>
          <div class="card-footer bg-white border-0 pb-3">
            <a href="event-details.php?id=3" class="btn btn-outline-primary btn-sm">Details</a>
            <a href="register-event.php?id=3" class="btn btn-primary btn-sm">Register</a>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm">
          <div class="card-body">
            <h3 class="h5 card-title">Campus Movie Night</h3>
            <p class="mb-1"><b>Category:</b> Social Event</p>
            <p class="mb-1"><b>Date:</b> Nov 20</p>
            <p class="mb-1"><b>Time:</b> 7:00 PM</p>
            <p class="mb-1"><b>Place:</b> Business Building</p>
            <p class="mb-0"><b>Organizer:</b> Student Union</p>
          </div>
          <div class="card-footer bg-white border-0 pb-3">
            <a href="event-details.php?id=4" class="btn btn-outline-primary btn-sm">Details</a>
            <a href="register-event.php?id=4" class="btn btn-primary btn-sm">Register</a>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm">
          <div class="card-body">
            <h3 class="h5 card-title">Inter-Faculty Football Cup</h3>
            <p class="mb-1"><b>Category:</b> Sports</p>
            <p class="mb-1"><b>Date:</b> Nov 25</p>
            <p class="mb-1"><b>Time:</b> 4:00 PM</p>
            <p class="mb-1"><b>Place:</b> Nadi alnosor Stadium</p>
            <p class="mb-0"><b>Organizer:</b> Sports Committee</p>
          </div>
          <div class="card-footer bg-white border-0 pb-3">
            <a href="event-details.php?id=5" class="btn btn-outline-primary btn-sm">Details</a>
            <a href="register-event.php?id=5" class="btn btn-primary btn-sm">Register</a>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm">
          <div class="card-body">
            <h3 class="h5 card-title">Photography Workshop</h3>
            <p class="mb-1"><b>Category:</b> Workshop</p>
            <p class="mb-1"><b>Date:</b> Dec 1</p>
            <p class="mb-1"><b>Time:</b> 11:00 AM</p>
            <p class="mb-1"><b>Place:</b> Building A, Room B12</p>
            <p class="mb-0"><b>Organizer:</b> Art Society</p>
          </div>
          <div class="card-footer bg-white border-0 pb-3">
            <a href="EventDetails.php" class="btn btn-outline-primary btn-sm">Details</a>
            <a href="register-event.php?id=6" class="btn btn-primary btn-sm">Register</a>
          </div>
        </div>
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
</script><script>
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