<?php
if (session_status() === PHP_SESSION_NONE) session_start();

function is_logged_in(): bool { return isset($_SESSION['user']); }
function current_user_id(): ?int { return $_SESSION['user']['id'] ?? null; }
function current_user_role(): string { return $_SESSION['user']['role'] ?? 'guest'; }
function is_admin(): bool { return current_user_role() === 'admin'; }
function require_login(): void { if (!is_logged_in()) { header('Location: login.php'); exit; } }
function require_admin(): void { require_login(); if (!is_admin()) { http_response_code(403); die('Pristup dopušten samo administratoru.'); } }
function h($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

function slugify_title(string $title): string {
    $ascii = @iconv('UTF-8', 'ASCII//TRANSLIT', $title);
    if ($ascii === false) $ascii = $title;
    $slug = strtolower(trim(preg_replace('/[^a-z0-9]+/i', '-', $ascii), '-'));
    $special = [
        'schindler-s-list' => 'schindlers-list',
        'the-lord-of-the-rings-the-return-of-the-king' => 'lord-of-the-rings-return-of-the-king',
        'one-flew-over-the-cuckoo-s-nest' => 'one-flew-over-the-cuckoos-nest',
        'star-wars-episode-iv-a-new-hope' => 'star-wars-a-new-hope',
        'terminator-2-judgment-day' => 'terminator-2-judgment-day',
        'il-buono-il-brutto-il-cattivo' => 'il-buono-il-brutto-il-cattivo'
    ];
    return $special[$slug] ?? $slug;
}

function poster_src(?string $poster, string $title): string {
    $root = dirname(__DIR__);
    $candidates = [];
    if ($poster) {
        $candidates[] = $poster;
        if (!preg_match('/\.(jpg|jpeg|png|webp)$/i', $poster)) {
            $candidates[] = $poster . '.jpg';
            $candidates[] = $poster . '.png';
            $candidates[] = $poster . '.webp';
        }
    }
    $slug = slugify_title($title);
    foreach (['jpg','jpeg','png','webp'] as $ext) {
        $candidates[] = 'posteri/' . $slug . '.' . $ext;
        $candidates[] = 'public/posteri/' . $slug . '.' . $ext;
    }
    foreach ($candidates as $path) {
        if ($path && file_exists($root . '/' . $path)) return $path;
    }
    return 'public/assets/lucix-vhs-tape.png';
}
?>
