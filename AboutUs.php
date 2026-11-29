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
  <title>CampusPulse - About Us</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="style.css" rel="stylesheet"><script src="theme.js"></script>
</head>

<body>

  <nav class="navbar navbar-expand navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand fw-bold" href="Homepage.php">CampusPulse</a>
      <ul class="navbar-nav ms-auto flex-wrap">
        <li class="nav-item"><a class="nav-link" href="Homepage.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="events.php">All Events</a></li>
        <li class="nav-item"><a class="nav-link active" href="AboutUs.php">About</a></li>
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

    <h2>About CampusPulse</h2>
    <p class="lead">
      CampusPulse is one place for everything happening at the university.
      Students find events, organizers manage them, and administrators keep
      everything running smoothly.
    </p>

    <hr class="my-5">

    <h2>Why We Built It</h2>
    <p>Events used to get lost, so we fixed three problems:</p>
    <div class="row g-3">
      <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm">
          <div class="card-body">
            <h3 class="h5">Students miss events</h3>
            <p class="mb-0">because announcements are scattered across social media groups.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm">
          <div class="card-body">
            <h3 class="h5">Organizers struggle</h3>
            <p class="mb-0">to manage registrations and track who actually shows up.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm">
          <div class="card-body">
            <h3 class="h5">The university needs one place</h3>
            <p class="mb-0">to publish and keep an eye on campus activities.</p>
          </div>
        </div>
      </div>
    </div>

    <hr class="my-5">

    <h2>Who Is It For?</h2>
    <div class="row g-3">
      <div class="col-md-4">
        <div class="card h-100 shadow-sm">
          <div class="card-header bg-primary text-white fw-bold">Students</div>
          <div class="card-body">
            <p class="mb-0">Discover workshops, seminars, competitions and social events. Register in one click and keep
              track of your upcoming events.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card h-100 shadow-sm">
          <div class="card-header bg-success text-white fw-bold">Event Organizers</div>
          <div class="card-body">
            <p class="mb-0">Student clubs, societies and staff can publish events, see who registered and track
              attendance.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card h-100 shadow-sm">
          <div class="card-header bg-dark text-white fw-bold">Administrators</div>
          <div class="card-body">
            <p class="mb-0">Review and approve events, manage users and monitor activity across the platform.</p>
          </div>
        </div>
      </div>
    </div>

    <hr class="my-5">

    <h2>Our Goal</h2>
    <p class="fs-5">
      Better communication, easier event management, and more students taking part in campus life.
    </p>

    <hr class="my-5">

    <h2>Meet the Team</h2>
    <div class="row g-3 text-center mb-4">
      <div class="col-6 col-md-4 col-lg">
        <div class="p-3 rounded bg-primary-subtle fw-bold">Mohamed Abubaker</div>
      </div>
      <div class="col-6 col-md-4 col-lg">
        <div class="p-3 rounded bg-success-subtle fw-bold">Abdelaziz Abubaker</div>
      </div>
      <div class="col-6 col-md-4 col-lg">
        <div class="p-3 rounded bg-warning-subtle fw-bold">Yousif Osman</div>
      </div>
      <div class="col-6 col-md-4 col-lg">
        <div class="p-3 rounded bg-danger-subtle fw-bold">Awad Fikri</div>
      </div>
      <div class="col-6 col-md-4 col-lg">
        <div class="p-3 rounded bg-info-subtle fw-bold">Abdelsalam</div>
      </div>
    </div>
    <p>Built for our Web Programming course using HTML, CSS, JavaScript, PHP and MySQL.</p>

    <a href="ContactUs.php" class="btn btn-primary">Got a question? Contact us</a>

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