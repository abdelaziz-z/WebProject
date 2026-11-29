<?php
header('Content-Type: application/json; charset=utf-8');
require 'db.php';

$kw = trim($_GET['keyword'] ?? '');
$kw = mb_substr($kw, 0, 100);

$like = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $kw) . '%';

try {
    $stmt = $pdo->prepare("
        SELECT e.event_id, e.title, e.category, e.event_date, e.event_time, e.place, e.seats,
               (SELECT COUNT(*) FROM registrations r
                WHERE r.event_id = e.event_id AND r.status <> 'cancelled') AS taken
        FROM events e
        WHERE e.status = 'approved'
          AND e.event_date >= CURDATE()
          AND (e.title LIKE ? OR e.place LIKE ? OR e.category LIKE ? OR e.description LIKE ?)
        ORDER BY e.event_date, e.event_time
        LIMIT 20
    ");
    $stmt->execute([$like, $like, $like, $like]);
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
} catch (Throwable $e) {
    http_response_code(500);
    error_log($e->getMessage());
    echo json_encode(['error' => $e->getMessage()]);
}