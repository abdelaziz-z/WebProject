<?php
const REMEMBER_COOKIE = 'remember_me';
const REMEMBER_DAYS   = 30;

function remember_cookie_options(int $expires): array {
    return [
        'expires'  => $expires,
        'path'     => '/',
        'secure'   => !empty($_SERVER['HTTPS']),
        'httponly' => true,
        'samesite' => 'Lax',
    ];
}

// Call after a successful login when the box is ticked
function remember_create(PDO $pdo, int $userId): void {
    $selector  = bin2hex(random_bytes(12));   // 24 chars
    $validator = bin2hex(random_bytes(32));
    $expires   = time() + REMEMBER_DAYS * 86400;

    $stmt = $pdo->prepare(
        "INSERT INTO remember_tokens (user_id, selector, validator_hash, expires_at)
         VALUES (?, ?, ?, FROM_UNIXTIME(?))"
    );
    $stmt->execute([$userId, $selector, hash('sha256', $validator), $expires]);

    setcookie(REMEMBER_COOKIE, $selector . ':' . $validator, remember_cookie_options($expires));
}

// Call on logout
function remember_forget(PDO $pdo): void {
    if (!empty($_COOKIE[REMEMBER_COOKIE])) {
        $selector = explode(':', $_COOKIE[REMEMBER_COOKIE])[0];
        $pdo->prepare("DELETE FROM remember_tokens WHERE selector = ?")->execute([$selector]);
    }
    setcookie(REMEMBER_COOKIE, '', remember_cookie_options(time() - 3600));
}

// Call at the top of pages, after session_start()
function remember_autologin(PDO $pdo): void {
    if (!empty($_SESSION['user_id']) || empty($_COOKIE[REMEMBER_COOKIE])) {
        return;
    }
    $parts = explode(':', $_COOKIE[REMEMBER_COOKIE]);
    if (count($parts) !== 2) {
        return;
    }
    [$selector, $validator] = $parts;

    $stmt = $pdo->prepare(
        "SELECT user_id, validator_hash FROM remember_tokens
         WHERE selector = ? AND expires_at > NOW()"
    );
    $stmt->execute([$selector]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row && hash_equals($row['validator_hash'], hash('sha256', $validator))) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$row['user_id'];

        // rotate: replace the used token with a new one
        $pdo->prepare("DELETE FROM remember_tokens WHERE selector = ?")->execute([$selector]);
        remember_create($pdo, (int)$row['user_id']);
    } else {
        remember_forget($pdo);   // invalid or expired: clear the cookie
    }
}