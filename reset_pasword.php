
<?php
require_once 'config.php';

$accounts = [
    ['admin', 'Admin123!'],
    ['karyawan', 'Karyawan123!']
];

foreach ($accounts as $account) {
    $username = $account[0];
    $password = password_hash($account[1], PASSWORD_DEFAULT);

    $stmt = $pdo->prepare(
        "UPDATE users SET password = ? WHERE username = ?"
    );

    $stmt->execute([$password, $username]);
}

echo "Password akun berhasil diperbarui.";
