<?php
session_start();
require 'db.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = trim($_POST['student_id'] ?? '');
    $name = trim($_POST['full_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($id === '' || $name === '' || $phone === '' || $email === '') {
        $error = "Please fill in every field.";
    } elseif (strlen($id) > 20) {
        $error = "Student ID is too long (20 characters max).";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "That email doesn't look valid.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    } else {
        $check = $pdo->prepare("SELECT 1 FROM users WHERE user_id = ? OR email = ?");
        $check->execute([$id, $email]);

        if ($check->fetch()) {
            $error = "That Student ID or email is already registered.";
        } else {
            $stmt = $pdo->prepare("INSERT INTO users (user_id, full_name, phone, email, password, role)
                                   VALUES (?, ?, ?, ?, ?, 'student')");
            $stmt->execute([$id, $name, $phone, $email, password_hash($password, PASSWORD_DEFAULT)]);
            header("Location: login.php?registered=1");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <script src="theme.js"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CampusPulse - Sign Up</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet"><script src="theme.js"></script>
</head>

<body>

    <div class="container min-vh-100 d-flex flex-column justify-content-center py-4">

        <div class="text-center mb-4">
            <h1 class="display-4 fw-bold text-primary">CampusPulse</h1>
            <p class="lead fst-italic mb-0">Your Campus, Your Events!</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-11 col-sm-8 col-md-6 col-lg-4">
                <div class="card shadow border-0">
                    <div class="card-body p-4">

                        <h2 class="h3 mb-4">New Student? Sign Up!</h2>
                        <?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

                        <form action="signup.php" method="post">
                            <div class="mb-3">
                                <label for="student_id" class="form-label fw-bold">Student ID:</label>
                                <input type="text" class="form-control" id="student_id" name="student_id" required>
                            </div>

                            <div class="mb-3">
                                <label for="full_name" class="form-label fw-bold">Full Name:</label>
                                <input type="text" class="form-control" id="full_name" name="full_name" required>
                            </div>

                            <div class="mb-3">
                                <label for="phone" class="form-label fw-bold">Phone Number:</label>
                                <input type="tel" class="form-control" id="phone" name="phone" required>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label fw-bold">Email:</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>

                            <div class="mb-4">
                                <label for="password" class="form-label fw-bold">Password:</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">Sign Up</button>
                        </form>

                    </div>
                </div>
            </div>
        </div>

        <p class="text-center fst-italic mt-4 mb-0">Explore. Participate. Connect.</p>

    </div>

</body>

</html>