<?php
require_once __DIR__ . '/../config/api_client.php';
if (!empty($_SESSION['student'])) { header('Location: books.php'); exit; }
$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        apiData(apiRequest('/auth.php', 'POST', [
            'action' => 'student_login',
            'identifier' => trim((string) ($_POST['student_id'] ?? '')),
            'password' => (string) ($_POST['password'] ?? ''),
        ]));
        header('Location: books.php'); exit;
    } catch (Throwable $exception) { $error = $exception->getMessage(); }
}
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Student login · Student Portal</title><link href="../assets/css/student.css" rel="stylesheet"><script src="../assets/js/student.js" defer></script></head><body class="student-portal"><div class="portal-shell"><header class="portal-header"><svg class="portal-mark" width="36" height="36" viewBox="0 0 36 36" fill="none" aria-hidden="true"><path d="M5 8h9a6 6 0 0 1 6 6v15a9 9 0 0 0-6-2H5V8Z" stroke="currentColor" stroke-width="2"/><path d="M31 8h-5a6 6 0 0 0-6 6v15a9 9 0 0 1 6-2h5V8Z" stroke="currentColor" stroke-width="2"/></svg><div class="portal-identity"><span class="portal-brand">Student Portal</span><span class="portal-context">University Digital Library</span></div></header><main class="login-layout"><section class="login-panel" aria-labelledby="login-title"><div class="login-form-wrap"><h1 id="login-title">Welcome back.</h1><p class="login-description">Sign in to explore the library collection and manage your reservations.</p><form id="student-login-form" method="post"><div class="field-group"><label for="student-id" class="form-label">Student ID or email</label><input id="student-id" name="student_id" class="form-control" type="text" autocomplete="username" required><p id="student-id-error" class="field-error" hidden>Enter your student ID or email.</p></div><div class="field-group"><label for="student-password" class="form-label">Password</label><div class="password-field"><input id="student-password" name="password" class="form-control" type="password" autocomplete="current-password" required><button id="toggle-password" class="password-toggle" type="button" aria-controls="student-password" aria-pressed="false">Show</button></div><p id="password-error" class="field-error" hidden>Enter your password.</p></div><button id="login-button" class="btn login-button" type="submit">Sign in <svg width="22" height="18" viewBox="0 0 24 20" fill="none" aria-hidden="true"><path d="M3 10h17m-6-6 6 6-6 6" stroke="currentColor" stroke-width="1.5"/></svg></button><?php if ($error): ?><div class="login-status" role="alert"><?= studentEscape($error) ?></div><?php endif; ?></form></div></section></main></div></body></html>
