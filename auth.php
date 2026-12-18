<?php
require_once __DIR__ . '/helpers.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'login') {
    verify_csrf();
    $stmt = $pdo->prepare("SELECT id, name, username, password, role, is_active FROM users WHERE username=? LIMIT 1");
    $stmt->execute([trim($_POST['username'] ?? '')]);
    $u = $stmt->fetch();
    if ($u && (int)$u['is_active'] === 1 && password_verify($_POST['password'] ?? '', $u['password'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id'=>(int)$u['id'], 'name'=>$u['name'], 'username'=>$u['username'], 'role'=>$u['role']];
        header('Location: index.php'); exit;
    }
    flash('Username atau password salah, atau akun tidak aktif.', 'error');
    header('Location: index.php?page=login'); exit;
}
if (($_GET['action'] ?? '') === 'logout') {
    $_SESSION = [];
    session_destroy();
    header('Location: index.php?page=login'); exit;
}
