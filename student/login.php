<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Student Portal login for the Integrated Student Portal and Library Management System.">
    <title>Student login · Student Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    <link href="../assets/css/student.css" rel="stylesheet">
    <script src="../assets/js/student.js" defer></script>
</head>
<body class="student-portal">
    <div class="portal-shell">
        <header class="portal-header">
            <svg class="portal-mark" width="36" height="36" viewBox="0 0 36 36" fill="none" aria-hidden="true"><path d="M5 8h9a6 6 0 0 1 6 6v15a9 9 0 0 0-6-2H5V8Z" stroke="currentColor" stroke-width="2"/><path d="M31 8h-5a6 6 0 0 0-6 6v15a9 9 0 0 1 6-2h5V8Z" stroke="currentColor" stroke-width="2"/></svg>
            <div class="portal-identity"><span class="portal-brand">Student Portal</span><span class="portal-context">University Digital Library</span></div>
        </header>

        <main class="login-layout">
            <div class="library-study" aria-hidden="true">
                <div class="library-shelf">
                    <div class="shelf-books">
                        <div class="shelf-book volume-literature"><span>Literature</span><i></i></div>
                        <div class="shelf-book volume-science"><span>Natural sciences</span><i></i></div>
                        <div class="shelf-book volume-history"><span>History</span><i></i></div>
                        <div class="shelf-book volume-arts"><span>Art &amp; architecture</span><i></i></div>
                        <div class="shelf-book volume-reference"><span>Reference</span><i></i></div>
                        <div class="shelf-book volume-philosophy"><span>Philosophy</span><i></i></div>
                    </div>
                    <div class="shelf-edge"></div>
                </div>
            </div>

            <section class="login-panel" aria-labelledby="login-title">
                <div class="login-form-wrap">
                    <h1 id="login-title">Welcome back.</h1>
                    <p class="login-description">Sign in to explore the library collection and manage your reservations.</p>
                    <form id="student-login-form" novalidate>
                        <!-- Controls deliberately have no name: this preview never submits credentials. -->
                        <div class="field-group">
                            <label for="student-id" class="form-label">Student ID</label>
                            <input id="student-id" class="form-control" type="text" autocomplete="username" required aria-describedby="student-id-error">
                            <p id="student-id-error" class="field-error" hidden>Enter your student ID.</p>
                        </div>
                        <div class="field-group">
                            <label for="student-password" class="form-label">Password</label>
                            <div class="password-field">
                                <input id="student-password" class="form-control" type="password" autocomplete="current-password" required aria-describedby="password-error">
                                <button id="toggle-password" class="password-toggle" type="button" aria-controls="student-password" aria-pressed="false" aria-label="Show password" hidden>Show</button>
                            </div>
                            <p id="password-error" class="field-error" hidden>Enter your password.</p>
                        </div>
                        <button id="login-button" class="btn login-button" type="submit" disabled>Sign in <svg width="22" height="18" viewBox="0 0 24 20" fill="none" aria-hidden="true"><path d="M3 10h17m-6-6 6 6-6 6" stroke="currentColor" stroke-width="1.5"/></svg></button>
                        <noscript><p class="preview-note">Enable JavaScript to try this login preview.</p></noscript>
                        <div id="login-status" class="login-status" role="status" aria-live="polite" aria-atomic="true" hidden></div>
                    </form>
                </div>
            </section>
        </main>

    </div>
</body>
</html>
