<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>CampusPulse - Manage Events</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="style.css" rel="stylesheet">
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

    <div class="table-responsive">
      <table class="table table-bordered align-middle bg-white">
        <thead class="table-dark">
          <tr>
            <th>Event</th>
            <th>Date</th>
            <th>Time</th>
            <th>Place</th>
            <th>Seats</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><input type="text" value="Web Development Workshop" class="form-control form-control-sm"></td>
            <td><input type="date" value="2026-11-02" class="form-control form-control-sm"></td>
            <td><input type="time" value="10:00" class="form-control form-control-sm"></td>
            <td><input type="text" value="Building B, Lab 204" class="form-control form-control-sm"></td>
            <td><input type="number" value="40" min="1" class="form-control form-control-sm"></td>
            <td><span class="badge text-bg-success">Approved</span></td>
            <td>
              <button type="button" class="btn btn-success btn-sm">Save</button>
              <button type="button" class="btn btn-danger btn-sm">Delete</button>
            </td>
          </tr>
          <tr>
            <td><input type="text" value="Meta Hacker" class="form-control form-control-sm"></td>
            <td><input type="date" value="2026-11-08" class="form-control form-control-sm"></td>
            <td><input type="time" value="09:00" class="form-control form-control-sm"></td>
            <td><input type="text" value="Business Cafeteria" class="form-control form-control-sm"></td>
            <td><input type="number" value="100" min="1" class="form-control form-control-sm"></td>
            <td><span class="badge text-bg-success">Approved</span></td>
            <td>
              <button type="button" class="btn btn-success btn-sm">Save</button>
              <button type="button" class="btn btn-danger btn-sm">Delete</button>
            </td>
          </tr>
          <tr>
            <td><input type="text" value="Career Day Seminar" class="form-control form-control-sm"></td>
            <td><input type="date" value="2026-11-15" class="form-control form-control-sm"></td>
            <td><input type="time" value="13:00" class="form-control form-control-sm"></td>
            <td><input type="text" value="Conference Hall" class="form-control form-control-sm"></td>
            <td><input type="number" value="200" min="1" class="form-control form-control-sm"></td>
            <td><span class="badge text-bg-success">Approved</span></td>
            <td>
              <button type="button" class="btn btn-success btn-sm">Save</button>
              <button type="button" class="btn btn-danger btn-sm">Delete</button>
            </td>
          </tr>
          <tr>
            <td><input type="text" value="Photography Basics Workshop" class="form-control form-control-sm"></td>
            <td><input type="date" value="2026-12-01" class="form-control form-control-sm"></td>
            <td><input type="time" value="11:00" class="form-control form-control-sm"></td>
            <td><input type="text" value="Art Building, Room 12" class="form-control form-control-sm"></td>
            <td><input type="number" value="25" min="1" class="form-control form-control-sm"></td>
            <td><span class="badge text-bg-warning">Waiting for approval</span></td>
            <td>
              <button type="button" class="btn btn-success btn-sm">Save</button>
              <button type="button" class="btn btn-danger btn-sm">Delete</button>
            </td>
          </tr>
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

</body>

</html>