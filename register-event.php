<?php
session_start();
require 'db.php';

$eid = (int)($_POST['event_id'] ?? $_GET['id'] ?? 0);

function back($eid, $type, $text) {
    global $pdo;
    if ($pdo->inTransaction()) { $pdo->rollBack(); }
    $_SESSION['flash'] = ['type' => $type, 'text' => $text];
    header("Location: event-details.php?id=" . (int)$eid);
    exit;
}


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: event-details.php?id=$eid");
    exit;
}

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
if ($_SESSION['role'] !== 'student') {
    back($eid, 'danger', 'Only students can register for events.');
}

$sid = $_SESSION['user_id'];
$action = $_POST['action'] ?? 'register';


if ($action === 'cancel') {
    $ev = $pdo->prepare("SELECT event_date FROM events WHERE event_id = ?");
    $ev->execute([$eid]);
    $date = $ev->fetchColumn();

    if (!$date || $date < date('Y-m-d')) {
        back($eid, 'danger', 'You cannot cancel after the event date.');
    }

    $upd = $pdo->prepare("UPDATE registrations SET status = 'cancelled'
                          WHERE event_id = ? AND student_id = ? AND status = 'registered'");
    $upd->execute([$eid, $sid]);

    if ($upd->rowCount() > 0) {
        back($eid, 'success', 'Your registration was cancelled.');
    }
    back($eid, 'danger', 'You are not registered for this event.');
}


$pdo->beginTransaction();


$stmt = $pdo->prepare("SELECT * FROM events WHERE event_id = ? FOR UPDATE");
$stmt->execute([$eid]);
$event = $stmt->fetch();

if (!$event || $event['status'] !== 'approved') {
    back($eid, 'danger', 'This event is not available.');
}
if ($event['event_date'] < date('Y-m-d')) {
    back($eid, 'danger', 'This event has already happened.');
}

$team = null;
if ($event['category'] === 'competition') {
    $team = trim($_POST['team_name'] ?? '');
    if ($team === '') {
        back($eid, 'danger', 'Please enter a team name for this competition.');
    }
    if (mb_strlen($team) > 100) {
        back($eid, 'danger', 'Team name must be 100 characters or less.');
    }
}

$stmt = $pdo->prepare("SELECT * FROM registrations WHERE event_id = ? AND student_id = ?");
$stmt->execute([$eid, $sid]);
$existing = $stmt->fetch();

if ($existing && $existing['status'] !== 'cancelled') {
    back($eid, 'info', 'You are already registered for this event.');
}

$stmt = $pdo->prepare("SELECT COUNT(*) FROM registrations WHERE event_id = ? AND status <> 'cancelled'");
$stmt->execute([$eid]);
if ((int)$stmt->fetchColumn() >= (int)$event['seats']) {
    back($eid, 'danger', 'Sorry, this event is full.');
}

if ($existing) {  
    $pdo->prepare("UPDATE registrations SET status = 'registered', team_name = ?, registered_on = NOW()
                   WHERE registration_id = ?")
        ->execute([$team, $existing['registration_id']]);
} else {
    $pdo->prepare("INSERT INTO registrations (event_id, student_id, team_name) VALUES (?, ?, ?)")
        ->execute([$eid, $sid, $team]);
}

$pdo->commit();
back($eid, 'success', 'You are registered! See you at ' . $event['title'] . '.');