<?php
require_once __DIR__ . '/../config/auth.php';
if (currentAdmin()) redirect('dashboard.php');
$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifier = trim((string) ($_POST['identifier'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $statement = db()->prepare('SELECT id, username, full_name, email, password_hash FROM admins WHERE username = :identifier_username OR email = :identifier_email LIMIT 1');
    $statement->execute(['identifier_username' => $identifier, 'identifier_email' => $identifier]);
    $admin = $statement->fetch();
    if ($admin && password_verify($password, $admin['password_hash'])) {
        unset($admin['password_hash']); session_regenerate_id(true); $_SESSION['admin'] = $admin; redirect('dashboard.php');
    }
    $error = 'The username/email or password is incorrect.';
}
?><!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Admin sign in · Library Management System</title><link href="../assets/css/library.css" rel="stylesheet"><script src="../assets/js/library.js" defer></script></head>
<body class="library-app"><div class="library-shell"><header class="library-header"><svg class="library-mark" width="38" height="38" viewBox="0 0 36 36" fill="none" aria-hidden="true"><path d="M5 8h9a6 6 0 0 1 6 6v15a9 9 0 0 0-6-2H5V8Z" stroke="currentColor" stroke-width="2"/><path d="M31 8h-5a6 6 0 0 0-6 6v15a9 9 0 0 1 6-2h5V8Z" stroke="currentColor" stroke-width="2"/></svg><span class="library-brand">Library Management System</span></header><main class="admin-login" aria-labelledby="admin-login-title"><div class="admin-login-heading"><h1 id="admin-login-title">Admin sign in.</h1><p>Use your library staff credentials.</p></div><div class="admin-login-panel"><form id="admin-login-form" method="post"><div class="library-field"><label for="admin-identifier">Username or email</label><input id="admin-identifier" name="identifier" type="text" autocomplete="username" required><p id="admin-identifier-error" class="library-field-error" hidden>Enter your username or email.</p></div><div class="library-field"><label for="admin-password">Password</label><div class="library-password-field"><input id="admin-password" name="password" type="password" autocomplete="current-password" required><button id="admin-password-toggle" class="library-password-toggle" type="button" aria-label="Show password" aria-controls="admin-password" aria-pressed="false">Show</button></div><p id="admin-password-error" class="library-field-error" hidden>Enter your password.</p></div><button id="admin-sign-in" class="library-primary-button" type="submit">Sign in</button><?php if ($error): ?><div id="admin-login-status" class="library-status" role="alert"><?= e($error) ?></div><?php endif; ?></form></div></main></div></body></html>
