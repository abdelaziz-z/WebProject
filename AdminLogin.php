<?php
session_start();
if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit;
}
require 'db.php';

$error = "";
$maxTries = 5;       
$lockSeconds = 60;   

if (($_SESSION['role'] ?? '') === 'admin') {
    header("Location: Admindashboard.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = trim($_POST['admin_id'] ?? '');
    $password = $_POST['password'] ?? '';

    if (($_SESSION['admin_tries'] ?? 0) >= $maxTries && time() < ($_SESSION['admin_lock'] ?? 0)) {
        $error = "Too many failed attempts. Try again in a minute.";
    } elseif ($id === '' || $password === '') {
        $error = "Please enter your Admin ID and password.";
    } elseif (mb_strlen($id) > 20) {
        $error = "Wrong ID or password.";
    } else {
        try {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
            $stmt->execute([$id]);
            $user = $stmt->fetch();

            if (!$user || !password_verify($password, $user['password'])) {
                $error = "Wrong ID or password.";
            } elseif ($user['role'] !== 'admin') {
                // same message on purpose: don't reveal which IDs exist
                $error = "Wrong ID or password.";
            } elseif ($user['status'] === 'blocked') {
                $error = "This account is blocked.";
            } else {
                session_regenerate_id(true);
                unset($_SESSION['admin_tries'], $_SESSION['admin_lock']);
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['role'] = $user['role'];
                header("Location: Admindashboard.php");
                exit;
            }
        } catch (Exception $e) {
            $error = "Something went wrong. Please try again.";
        }

        if ($error === "Wrong ID or password.") {
            $_SESSION['admin_tries'] = ($_SESSION['admin_tries'] ?? 0) + 1;
            if ($_SESSION['admin_tries'] >= $maxTries) {
                $_SESSION['admin_lock'] = time() + $lockSeconds;
                $_SESSION['admin_tries'] = $maxTries;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>CampusPulse - Admin Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="style.css" rel="stylesheet">
  <script src="theme.js"></script>
</head>

<body>

  <div class="container min-vh-100 d-flex flex-column justify-content-center py-4">

    <div class="text-center mb-4">
      <h1 class="display-4 fw-bold text-dark">CampusPulse</h1>
      <p class="lead fst-italic mb-1">Your Campus, Your Events!</p>
      <p class="text-muted">Administrator access only.</p>
    </div>

    <div class="row justify-content-center">
      <div class="col-11 col-sm-8 col-md-6 col-lg-4">
        <div class="card shadow border-0">
          <div class="card-header bg-dark text-white fw-bold">Admin Login</div>
          <div class="card-body p-4">

            <?php if ($error): ?>
              <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form action="AdminLogin.php" method="post" novalidate>

              <div class="mb-3">
                <label for="admin_id" class="form-label fw-bold">Admin ID:</label>
                <input type="text" class="form-control" id="admin_id" name="admin_id" maxlength="20"
                       value="<?= htmlspecialchars($_POST['admin_id'] ?? '') ?>" required autofocus>
              </div>

              <div class="mb-4">
                <label for="password" class="form-label fw-bold">Password:</label>
                <input type="password" class="form-control" id="password" name="password" required>
              </div>

              <button type="submit" class="btn btn-dark w-100">Login</button>
            </form>

            <hr class="my-4">

            <a href="login.php" class="btn btn-outline-secondary w-100 mb-2">&laquo; Student login</a>
            <a href="OrganizorLogin.php" class="btn btn-outline-secondary w-100">Organizer login</a>

          </div>
        </div>
      </div>
    </div>

    <p class="text-center fst-italic mt-4 mb-0">Explore. Participate. Connect.</p>

  </div>

</body>

</html>