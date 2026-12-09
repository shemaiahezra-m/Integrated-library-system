<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Staff sign-in for the Library Management System.">
    <title>Admin sign in · Library Management System</title>
    <link href="../assets/css/library.css" rel="stylesheet">
    <script src="../assets/js/library.js" defer></script>
</head>
<body class="library-app">
    <div class="library-shell">
        <header class="library-header">
            <svg class="library-mark" width="38" height="38" viewBox="0 0 36 36" fill="none" aria-hidden="true"><path d="M5 8h9a6 6 0 0 1 6 6v15a9 9 0 0 0-6-2H5V8Z" stroke="currentColor" stroke-width="2"/><path d="M31 8h-5a6 6 0 0 0-6 6v15a9 9 0 0 1 6-2h5V8Z" stroke="currentColor" stroke-width="2"/></svg>
            <span class="library-brand">Library Management System</span>
        </header>
        <main class="admin-login" aria-labelledby="admin-login-title">
            <div class="admin-login-heading">
                <h1 id="admin-login-title">Admin sign in.</h1>
                <p>Use your library staff credentials.</p>
            </div>
            <div class="admin-login-panel">
                <form id="admin-login-form" novalidate>
                    <!-- Preview controls have no names, so credentials cannot be submitted. -->
                    <div class="library-field">
                        <label for="admin-identifier">Username or email</label>
                        <input id="admin-identifier" type="text" autocomplete="username" autocapitalize="none" spellcheck="false" required aria-describedby="admin-identifier-error">
                        <p id="admin-identifier-error" class="library-field-error" hidden>Enter your username or email.</p>
                    </div>
                    <div class="library-field">
                        <label for="admin-password">Password</label>
                        <div class="library-password-field">
                            <input id="admin-password" type="password" autocomplete="current-password" required aria-describedby="admin-password-error">
                            <button id="admin-password-toggle" class="library-password-toggle" type="button" aria-label="Show password" aria-controls="admin-password" aria-pressed="false" hidden>Show</button>
                        </div>
                        <p id="admin-password-error" class="library-field-error" hidden>Enter your password.</p>
                    </div>
                    <button id="admin-sign-in" class="library-primary-button" type="submit" disabled>Sign in<svg width="22" height="18" viewBox="0 0 24 20" fill="none" aria-hidden="true"><path d="M3 10h17m-6-6 6 6-6 6" stroke="currentColor" stroke-width="1.5"/></svg></button>
                    <p class="library-preview-note">Frontend preview. Use sample details only.</p>
                    <noscript><p class="library-preview-note">Enable JavaScript to try the sign-in preview.</p></noscript>
                    <div id="admin-login-status" class="library-status" role="status" aria-live="polite" aria-atomic="true" hidden></div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
