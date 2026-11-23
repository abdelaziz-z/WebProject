<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>CampusPulse - Home</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="style.css" rel="stylesheet">
</head>

<body>

  <nav class="navbar navbar-expand navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand fw-bold" href="Homepage.php">CampusPulse</a>
      <ul class="navbar-nav ms-auto flex-wrap">
        <li class="nav-item"><a class="nav-link active" href="Homepage.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="events.php">All Events</a></li>
        <li class="nav-item"><a class="nav-link" href="AboutUs.php">About Us</a></li>
        <li class="nav-item"><a class="nav-link" href="ContactUs.php">Contact Us</a></li>
        <li class="nav-item"><a class="nav-link" href="StudentDashboard.php">Student Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="OrganizorLogin.php">Organizer Login</a></li>
        <li class="nav-item"><a class="nav-link" href="Admindashboard.php">Admin Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="login.php">Logout</a></li>
      </ul>
    </div>
  </nav>

  <header class="bg-primary bg-gradient text-white text-center py-5">
    <div class="container">
      <h1 class="display-4 fw-bold">CampusPulse</h1>
      <p class="lead fst-italic">Your Campus, Your Events!</p>
      <h2 class="h4">Hey there</h2>
      <p>Bored this week? Not anymore. Here's what's happening on campus.</p>

      <form action="events.php" method="get" class="row justify-content-center">
        <div class="col-md-6">
          <div class="input-group">
            <input type="text" name="keyword" class="form-control" placeholder="Search for an event...">
            <button type="submit" class="btn btn-warning">Search</button>
          </div>
        </div>
      </form>
    </div>
  </header>

  <main class="container my-5">

    <div class="card border-warning shadow mb-5">
      <div class="card-header bg-warning fw-bold">Event of the Week</div>
      <div class="card-body">
        <h3 class="card-title">Meta Hacker</h3>
        <p class="card-text"><b>Date:</b> Nov 8 &nbsp; <b>Time:</b> 9:00 AM &nbsp; <b>Place:</b> business cafteria</p>
        <p class="card-text">24 hours. Your team. One big idea. Win and Get a Big Prize.</p>
        <form action="register-event.php" method="post">
          <input type="hidden" name="event_id" value="2">
          <button type="submit" class="btn btn-primary">Register</button>
        </form>
      </div>
    </div>

    <h2 class="mb-4">Happening Soon</h2>
    <div class="row g-4">

      <div class="col-md-4">
        <div class="card h-100 shadow-sm">
          <div class="card-body">
            <h3 class="h5 card-title">Web Development Workshop</h3>
            <p class="card-text"><b>Date:</b> Nov 2<br><b>Time:</b> 10:00 AM<br><b>Place:</b> Building B, Lab 204</p>
          </div>
          <div class="card-footer bg-white border-0 pb-3">
            <a href="event-details.php?id=1" class="btn btn-outline-primary btn-sm">Details</a>
            <a href="register-event.php?id=1" class="btn btn-primary btn-sm">Register</a>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card h-100 shadow-sm">
          <div class="card-body">
            <h3 class="h5 card-title">Career Day Seminar</h3>
            <p class="card-text"><b>Date:</b> Nov 15<br><b>Time:</b> 1:00 PM<br><b>Place:</b> Conference Hall</p>
          </div>
          <div class="card-footer bg-white border-0 pb-3">
            <a href="event-details.php?id=3" class="btn btn-outline-primary btn-sm">Details</a>
            <a href="register-event.php?id=3" class="btn btn-primary btn-sm">Register</a>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card h-100 shadow-sm">
          <div class="card-body">
            <h3 class="h5 card-title">Campus Movie Night</h3>
            <p class="card-text"><b>Date:</b> Nov 20<br><b>Time:</b> 7:00 PM<br><b>Place:</b> Open Theater</p>
          </div>
          <div class="card-footer bg-white border-0 pb-3">
            <a href="event-details.php?id=4" class="btn btn-outline-primary btn-sm">Details</a>
            <a href="register-event.php?id=4" class="btn btn-primary btn-sm">Register</a>
          </div>
        </div>
      </div>

    </div>

    <div class="text-center mt-4">
      <a href="events.php" class="btn btn-dark">See all events &raquo;</a>
    </div>

    <h2 class="mt-5 mb-4">What's Your Vibe?</h2>
    <div class="row g-3 text-center">
      <div class="col-6 col-md-3">
        <div class="p-3 rounded bg-primary-subtle h-100">
          <h3 class="h5">Feeling curious?</h3>
          <p class="mb-0">Learn something new at a workshop or a seminar.</p>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="p-3 rounded bg-danger-subtle h-100">
          <h3 class="h5">Feeling competitive?</h3>
          <p class="mb-0">Build, code and win at a hackathon or a contest.</p>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="p-3 rounded bg-success-subtle h-100">
          <h3 class="h5">Feeling social?</h3>
          <p class="mb-0">Meet new people at a movie night or a campus party.</p>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="p-3 rounded bg-warning-subtle h-100">
          <h3 class="h5">Feeling energetic?</h3>
          <p class="mb-0">Join a match or a tournament and get moving.</p>
        </div>
      </div>
    </div>

    <div class="alert alert-info text-center mt-5" id="tip">
      Tip: Students who join 3 events a semester make more friends!
    </div>

  </main>

  <footer class="bg-dark text-white text-center py-3">
    <p class="mb-0"><em>Explore. Participate. Connect.</em></p>
  </footer>

</body>

</html>