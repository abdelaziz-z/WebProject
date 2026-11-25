<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>CampusPulse - Organizer Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="style.css" rel="stylesheet">
</head>

<body>

  <nav class="navbar navbar-expand navbar-dark bg-dark">
    <div class="container">
<<<<<<< HEAD
      <a class="navbar-brand fw-bold" href="OrganizerDashboard.php">CampusPulse</a>
      <ul class="navbar-nav ms-auto flex-wrap">
        <li class="nav-item"><a class="nav-link active" href="OrganizerDashboard.php">Dashboard</a></li>
=======
      <a class="navbar-brand fw-bold" href="Organizerdashboard.php">CampusPulse</a>
      <ul class="navbar-nav ms-auto flex-wrap">
        <li class="nav-item"><a class="nav-link active" href="Organizerdashboard.php">Dashboard</a></li>
>>>>>>> 84819c66d7ca3478999b084889cea37a0ba56cb7
        <li class="nav-item"><a class="nav-link" href="CreateEvent.php">Create Event</a></li>
        <li class="nav-item"><a class="nav-link" href="ManageEvents.php">Manage Events</a></li>
        <li class="nav-item"><a class="nav-link" href="RegistrationsAttendance.php">Registrations &amp; Attendance</a>
        </li>
<<<<<<< HEAD
        <li class="nav-item"><a class="nav-link" href="login.php">Logout</a></li>
=======
        <li class="nav-item"><a class="nav-link" href="OrganizerLogin.php">Logout</a></li>
>>>>>>> 84819c66d7ca3478999b084889cea37a0ba56cb7
      </ul>
    </div>
  </nav>

  <header class="bg-primary bg-gradient text-white text-center py-4">
    <div class="container">
      <h1 class="display-5 fw-bold">Welcome back, Organizer!</h1>
      <p class="lead mb-0">Create events, fix mistakes and see who is coming, all from here.</p>
    </div>
  </header>

  <main class="container my-5">

    <h2 class="mb-3">Your Numbers</h2>
    <div class="row row-cols-1 row-cols-md-3 g-3 mb-5">
      <div class="col">
        <div class="card text-center shadow-sm h-100">
          <div class="card-body">
            <p class="display-5 fw-bold text-primary mb-1">4</p>
            <p class="text-muted mb-0">Events Published</p>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card text-center shadow-sm h-100">
          <div class="card-body">
            <p class="display-5 fw-bold text-warning mb-1">1</p>
            <p class="text-muted mb-0">Waiting for Approval</p>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card text-center shadow-sm h-100">
          <div class="card-body">
            <p class="display-5 fw-bold text-success mb-1">156</p>
            <p class="text-muted mb-0">Total Registrations</p>
          </div>
        </div>
      </div>
    </div>

    <h2 class="mb-3">What do you want to do?</h2>
    <div class="row g-3 mb-5">
      <div class="col-md-4">
        <a href="CreateEvent.php" class="btn btn-primary btn-lg w-100">Create a new event</a>
      </div>
      <div class="col-md-4">
        <a href="ManageEvents.php" class="btn btn-outline-primary btn-lg w-100">Edit or delete my events</a>
      </div>
      <div class="col-md-4">
        <a href="RegistrationsAttendance.php" class="btn btn-outline-primary btn-lg w-100">Check who registered</a>
      </div>
    </div>

    <h2 class="mb-3">Your Events</h2>
    <div class="table-responsive">
      <table class="table table-bordered table-striped align-middle bg-white">
        <thead class="table-dark">
          <tr>
            <th>Event</th>
            <th>Date</th>
            <th>Status</th>
            <th>Registered</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>Web Development Workshop</td>
            <td>Nov 2</td>
            <td><span class="badge text-bg-success">Approved</span></td>
            <td>32 / 40</td>
          </tr>
          <tr>
            <td>Meta Hacker</td>
            <td>Nov 8</td>
            <td><span class="badge text-bg-success">Approved</span></td>
            <td>58 / 100</td>
          </tr>
          <tr>
            <td>Career Day Seminar</td>
            <td>Nov 15</td>
            <td><span class="badge text-bg-success">Approved</span></td>
            <td>80 / 200</td>
          </tr>
          <tr>
            <td>Photography Basics Workshop</td>
            <td>Dec 1</td>
            <td><span class="badge text-bg-warning">Waiting for approval</span></td>
            <td>0 / 25</td>
          </tr>
        </tbody>
      </table>
    </div>

    <div class="alert alert-info mt-4">
      Tip: an event only shows up for students after an administrator approves it.
    </div>

  </main>

  <footer class="bg-dark text-white text-center py-3">
    <p class="mb-0"><em>Explore. Participate. Connect.</em></p>
  </footer>

</body>

</html>