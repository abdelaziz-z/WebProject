<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>CampusPulse - Approve Events</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="style.css" rel="stylesheet">
</head>

<body>

  <header class="bg-dark bg-gradient text-white text-center py-4">
    <div class="container">
      <h1 class="display-5 fw-bold">CampusPulse</h1>
      <p class="lead fst-italic">Your Campus, Your Events!</p>
<<<<<<< HEAD
      <a href="AdminDashboard.php" class="btn btn-outline-light btn-sm">&laquo; Back to Admin Dashboard</a>
=======
      <a href="Admindashboard.php" class="btn btn-outline-light btn-sm">&laquo; Back to Admin Dashboard</a>
>>>>>>> 84819c66d7ca3478999b084889cea37a0ba56cb7
    </div>
  </header>

  <main class="container my-5">

    <h2>Approve Events</h2>
    <p class="text-muted">These events are waiting for your decision. Students can only see an event after you approve
      it.</p>

    <div class="table-responsive">
      <table class="table table-bordered table-striped align-middle bg-white">
        <thead class="table-dark">
          <tr>
            <th>Event</th>
            <th>Category</th>
            <th>Organizer</th>
            <th>Date</th>
            <th>Place</th>
            <th>Description</th>
            <th>Decision</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>Photography Basics Workshop</td>
            <td>Workshop</td>
            <td>Photography Society</td>
            <td>Dec 1</td>
            <td>Art Building, Room 12</td>
            <td>Learn how to use light and angles to take better photos.</td>
            <td>
              <button type="button" class="btn btn-success btn-sm">Approve</button>
              <button type="button" class="btn btn-danger btn-sm">Reject</button>
            </td>
          </tr>
          <tr>
            <td>Inter-Faculty Football Cup</td>
            <td>Sports</td>
            <td>Sports Committee</td>
            <td>Nov 25</td>
            <td>Main Stadium</td>
            <td>Each faculty sends one team to fight for the cup.</td>
            <td>
              <button type="button" class="btn btn-success btn-sm">Approve</button>
              <button type="button" class="btn btn-danger btn-sm">Reject</button>
            </td>
          </tr>
          <tr>
            <td>Robotics Showcase</td>
            <td>Competition</td>
            <td>Engineering Society</td>
            <td>Dec 10</td>
            <td>Engineering Hall</td>
            <td>Teams show the robots they built during the semester.</td>
            <td>
              <button type="button" class="btn btn-success btn-sm">Approve</button>
              <button type="button" class="btn btn-danger btn-sm">Reject</button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

  </main>

  <footer class="bg-dark text-white text-center py-3">
    <p class="mb-0"><em>Explore. Participate. Connect.</em></p>
  </footer>

</body>

</html>