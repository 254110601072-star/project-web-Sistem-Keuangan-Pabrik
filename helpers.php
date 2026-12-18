<?php
require_once __DIR__ . '/config.php';

function e($value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function user(): ?array { return $_SESSION['user'] ?? null; }
function require_login(): void {
    if (!user()) { header('Location: index.php?page=login'); exit; }
}
function require_admin(): void {
    require_login();
    if (user()['role'] !== 'admin') { http_response_code(403); exit('Akses hanya untuk admin.'); }
}
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function verify_csrf(): void {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(419); exit('Token formulir tidak valid. Muat ulang halaman.');
    }
}
function flash(string $message, string $type='success'): void { $_SESSION['flash'] = [$message,$type]; }
function show_flash(): void {
    if (!empty($_SESSION['flash'])) {
        [$m,$t] = $_SESSION['flash']; unset($_SESSION['flash']);
        echo '<div class="alert '.e($t).'">'.e($m).'</div>';
    }
}
function rupiah($n): string { return 'Rp ' . number_format((float)$n, 0, ',', '.'); }
function can_view_report(array $row): bool {
    return user() && (user()['role'] === 'admin' || (int)$row['created_by'] === (int)user()['id']);
}
