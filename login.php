<?php

require 'remember.php';

echo "VERSION 2 - method: " . $_SERVER['REQUEST_METHOD'];
session_start();
require 'db.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = trim($_POST['student_id'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
    $stmt->execute([$id]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password'])) {
        $error = "Wrong ID or password.";
    } elseif ($user['status'] === 'blocked') {
        $error = "This account is blocked. Contact the administrator.";
    } else {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] === 'admin') {
            header("Location: Admindashboard.php");
        } elseif ($user['role'] === 'organizer') {
            header("Location: Organizerdashboard.php");
        } else {
            header("Location: StudentDashboard.php");
        }
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <script src="theme.js"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CampusPulse</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet"><script src="theme.js"></script>
</head>

<body>
    <div class="container min-vh-100 d-flex flex-column justify-content-center py-4">

        <div class="text-center mb-4">
            <h1 class="display-4 fw-bold text-primary">CampusPulse</h1>
            <p class="lead fst-italic mb-1">Your Campus, Your Events!</p>
            <p class="text-muted">Discover workshops, competitions, and university activities.</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-11 col-sm-8 col-md-6 col-lg-4">
                <div class="card shadow border-0">
                    <div class="card-body p-4">

                        <h2 class="h3 mb-4">Student Login</h2>
                        <?php if ($error): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                        <?php endif; ?>
                     <?php if (isset($_GET['registered'])): ?>
                      <div class="alert alert-success">Account created. You can log in now.</div>
                     <?php endif; ?>

                         <form action="login.php" method="post">
                            <div class="form-check mb-3">
  <input class="form-check-input" type="checkbox" name="remember" id="remember">
  <label class="form-check-label" for="remember">Remember me for 30 days</label>
</div>
                            <div class="mb-3">
                                <label for="student_id" class="form-label fw-bold">Student ID:</label>
                                <input type="text" class="form-control" id="student_id" name="student_id" required>
                            </div>

                            <div class="mb-4">
                                <label for="password" class="form-label fw-bold">Password:</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">Login</button>
                        </form>

                        <hr class="my-4">

                        <h3 class="h5">New Student? Sign Up!</h3>
                        <a href="signup.php" class="btn btn-outline-primary w-100 mt-2">Sign up</a>
                        <a  class = "btn btn-outline-primary w-100 mt-2" href="OrganizorLogin.php">OrganizorLogin</a>
                         <a  class = "btn btn-outline-primary w-100 mt-2" href="AdminLogin.php">AdminLogin</a>
                        

                    </div>
                </div>
            </div>
        </div>

        <p class="text-center fst-italic mt-4 mb-0">Explore. Participate. Connect.</p>

    </div>
</body>

</html>