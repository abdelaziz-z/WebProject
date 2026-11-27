<!DOCTYPE html>
<html lang="en">

<head>
  <script src="theme.js"></script>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>CampusPulse - Student Dashboard</title>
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
        <li class="nav-item"><a class="nav-link" href="MyRegistrations.php">My Registrations</a></li>
        <li class="nav-item"><a class="nav-link" href="StudentProfile.php">My Profile</a></li>
        <li class="nav-item"><a class="nav-link" href="login.php">Logout</a></li>
      </ul>
    </div>
  </nav>

  <header class="bg-primary bg-gradient text-white text-center py-4">
    <div class="container">
      <h1 class="display-5 fw-bold">Welcome back, Student!</h1>
      <p class="lead mb-0">Here is everything about your campus life in one place.</p>
    </div>
  </header>

  <main class="container my-5">

    <h2 class="mb-3">Your Numbers</h2>
    <div class="row row-cols-1 row-cols-md-3 g-3 mb-5">
      <div class="col">
        <div class="card text-center shadow-sm h-100">
          <div class="card-body">
            <p class="display-5 fw-bold text-primary mb-1">3</p>
            <p class="text-muted mb-0">Events Registered</p>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card text-center shadow-sm h-100">
          <div class="card-body">
            <p class="display-5 fw-bold text-success mb-1">2</p>
            <p class="text-muted mb-0">Coming Up This Month</p>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card text-center shadow-sm h-100">
          <div class="card-body">
            <p class="display-5 fw-bold text-warning mb-1">5</p>
            <p class="text-muted mb-0">Events Attended</p>
          </div>
        </div>
      </div>
    </div>

    <div class="row g-4 mb-5">

      <div class="col-md-7">
        <div class="card border-primary shadow h-100">
          <div class="card-header bg-primary text-white fw-bold">Your Next Event</div>
          <div class="card-body">
            <h3 class="h4">Web Development Workshop</h3>
            <p class="mb-1"><b>Date:</b> Nov 2</p>
            <p class="mb-1"><b>Time:</b> 10:00 AM</p>
            <p class="mb-1"><b>Place:</b> Building B, Lab 204</p>
            <p class="mb-0"><b>Organizer:</b> Computer Science Club</p>
          </div>
        </div>
      </div>

      <div class="col-md-5">
        <div class="card shadow-sm h-100">
          <div class="card-header fw-bold">Quick Links</div>
          <ul class="list-group list-group-flush">
            <li class="list-group-item"><a href="events.php">Find a new event to join</a></li>
            <li class="list-group-item"><a href="ContactUs.php">Need help? Contact us</a></li>
          </ul>
        </div>
      </div>

    </div>

    <h2 class="mb-3">You Might Like</h2>
    <div class="row g-3 mb-4">
      <div class="col-md-6">
        <div class="card shadow-sm h-100">
          <div class="card-body">
            <h3 class="h5">Meta Hacker</h3>
            <p class="text-muted">Competition, Nov 8</p>
            <a href="EventDetails.php?id=2" class="btn btn-outline-primary btn-sm">Details</a>
          </div>
        </div>
      </div>
      <div class="col-md-6">
        <div class="card shadow-sm h-100">
          <div class="card-body">
            <h3 class="h5">Campus Movie Night</h3>
            <p class="text-muted">Social Event, Nov 20</p>
            <a href="EventDetails.php?id=4" class="btn btn-outline-primary btn-sm">Details</a>
          </div>
        </div>
      </div>
    </div>

    <div class="alert alert-info text-center">
      Tip: the more events you join, the more people you meet.
    </div>

  </main>

  <footer class="bg-dark text-white text-center py-3">
    <p class="mb-0"><em>Explore. Participate. Connect.</em></p>
  </footer>

</body>

</html>