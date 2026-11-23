<?php
// seed.php - run ONCE, then delete this file
require 'db.php';

if ($pdo->query("SELECT COUNT(*) FROM users")->fetchColumn() > 0) {
    die("Already seeded. Delete seed.php.");
}

$pw = password_hash('Pass1234', PASSWORD_DEFAULT);

// user_id, full_name, phone, email, role
$users = [
    ['A001',     'Admin User',          '0100000001', 'admin@campuspulse.edu',  'admin'],
    ['O001',     'Tech Club',           '0100000002', 'techclub@campuspulse.edu', 'organizer'],
    ['O002',     'Student Activities',  '0100000003', 'activities@campuspulse.edu', 'organizer'],
    ['O003',     'Sports Committee',    '0100000004', 'sports@campuspulse.edu', 'organizer'],
    ['O004',     'Photography Society', '0100000005', 'photo@campuspulse.edu',  'organizer'],
    ['O005',     'Engineering Society', '0100000006', 'eng@campuspulse.edu',    'organizer'],
    ['S2026001', 'Mohamed Abubaker',    '0111111111', 'mohamed@campuspulse.edu', 'student'],
    ['S2026002', 'Abdelaziz Abubaker',  '0122222222', 'abdelaziz@campuspulse.edu', 'student'],
    ['S2026003', 'Yousif Osman',        '0133333333', 'yousif@campuspulse.edu', 'student'],
    ['S2026004', 'Awad Fikri',          '0144444444', 'awad@campuspulse.edu',   'student'],
    ['S2026005', 'Abdelsalam Ali',      '0155555555', 'abdelsalam@campuspulse.edu', 'student'],
];

$stmt = $pdo->prepare("INSERT INTO users (user_id, full_name, phone, email, password, role)
                       VALUES (?, ?, ?, ?, ?, ?)");
foreach ($users as $u) {
    $stmt->execute([$u[0], $u[1], $u[2], $u[3], $pw, $u[4]]);
}

// title, category, date, time, place, seats, description, organizer, status
$events = [
    ['Web Development Workshop', 'workshop', '2026-11-28', '10:00', 'Building B, Lab 204', 30,
     'Build your first responsive website from scratch.', 'O001', 'approved'],
    ['Meta Hacker', 'competition', '2026-11-30', '09:00', 'Business Cafeteria', 60,
     '24 hours. Your team. One big idea. Win and get a big prize.', 'O001', 'approved'],
    ['Career Day Seminar', 'seminar', '2026-12-05', '13:00', 'Conference Hall', 150,
     'Meet companies and learn how to start your career.', 'O002', 'approved'],
    ['Campus Movie Night', 'social', '2026-12-12', '19:00', 'Open Theater', 200,
     'Bring your friends and enjoy a movie under the stars.', 'O002', 'approved'],
    ['Photography Basics Workshop', 'workshop', '2026-12-01', '11:00', 'Art Building, Room 12', 25,
     'Learn how to use light and angles to take better photos.', 'O004', 'pending'],
    ['Inter-Faculty Football Cup', 'sports', '2026-11-25', '16:00', 'Main Stadium', 100,
     'Each faculty sends one team to fight for the cup.', 'O003', 'pending'],
    ['Robotics Showcase', 'competition', '2026-12-10', '12:00', 'Engineering Hall', 80,
     'Teams show the robots they built during the semester.', 'O005', 'pending'],
];

$stmt = $pdo->prepare("INSERT INTO events
    (title, category, event_date, event_time, place, seats, description, organizer_id, status)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
$ids = [];
foreach ($events as $e) {
    $stmt->execute($e);
    $ids[] = $pdo->lastInsertId();
}

// event index (from the list above), student, team_name, status
$regs = [
    [0, 'S2026001', null, 'registered'],
    [0, 'S2026002', null, 'registered'],
    [1, 'S2026001', 'Team Alpha', 'registered'],
    [1, 'S2026003', 'Team Alpha', 'registered'],
    [1, 'S2026004', 'Code Ninjas', 'registered'],
    [2, 'S2026002', null, 'registered'],
    [2, 'S2026005', null, 'cancelled'],
    [3, 'S2026003', null, 'registered'],
    [3, 'S2026004', null, 'registered'],
];

$stmt = $pdo->prepare("INSERT INTO registrations (event_id, student_id, team_name, status)
                       VALUES (?, ?, ?, ?)");
foreach ($regs as $r) {
    $stmt->execute([$ids[$r[0]], $r[1], $r[2], $r[3]]);
}

echo "Done! Users: " . count($users) . ", Events: " . count($events) . ", Registrations: " . count($regs);