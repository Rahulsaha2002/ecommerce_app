<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - DayNight Admin</title>
    <script src="/ecommerce_app/public/assets/js/templatemo-daynight-script.js"></script>
    <link rel="stylesheet" href="/ecommerce_app/public/assets/css/templatemo-daynight-style.css">
    <link rel="stylesheet" href="/ecommerce_app/public/assets/css/views/auth/login.css">
</head>
<body class="auth-screen auth-screen--login">
    <div class="auth-theme-toggle">
        <button class="auth-theme-btn" onclick="setTheme('snow')" title="Light" id="btn-snow">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="5" />
                <line x1="12" y1="1" x2="12" y2="3" />
                <line x1="12" y1="21" x2="12" y2="23" />
                <line x1="4.22" y1="4.22" x2="5.64" y2="5.64" />
                <line x1="18.36" y1="18.36" x2="19.78" y2="19.78" />
            </svg>
        </button>
        <button class="auth-theme-btn" onclick="setTheme('carbon')" title="Dark" id="btn-carbon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z" />
            </svg>
        </button>
    </div>

    <main class="auth-shell">
        <section class="auth-showcase auth-showcase--sunset">
            <div class="auth-showcase__badge">Admin Access</div>
            <h1 class="auth-showcase__title">Run your store from one clean dashboard.</h1>
            <p class="auth-showcase__text">Track revenue, manage products, review orders, and control access from a centered admin workspace with faster navigation.</p>
            <div class="auth-showcase__metrics">
                <div class="auth-metric">
                    <span class="auth-metric__value">24/7</span>
                    <span class="auth-metric__label">Store visibility</span>
                </div>
                <div class="auth-metric">
                    <span class="auth-metric__value">1 panel</span>
                    <span class="auth-metric__label">Products, orders, users</span>
                </div>
            </div>
        </section>

        <section class="auth-card-wrap">
            <div class="auth-card auth-card--warm">
                <div class="auth-brand">
                    <div class="auth-brand__icon">
                        <svg viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z" />
                        </svg>
                    </div>
                    <div>
                        <div class="auth-brand__name">DayNight</div>
                        <div class="auth-brand__sub">Admin Console</div>
                    </div>
                </div>

                <div class="auth-copy">
                    <h2 class="auth-copy__title">Welcome back</h2>
                    <p class="auth-copy__text">Sign in to access the admin panel and manage your ecommerce operations.</p>
                </div>

                <?php if ($msg = \Session::getFlash('error')): ?>
                    <div class="auth-alert auth-alert--error"><?= htmlspecialchars($msg) ?></div>
                <?php endif; ?>
                <?php if ($msg = \Session::getFlash('success')): ?>
                    <div class="auth-alert auth-alert--success"><?= htmlspecialchars($msg) ?></div>
                <?php endif; ?>

                <form class="auth-form" method="POST" action="/ecommerce_app/public/login">
                    <div class="auth-field">
                        <label>Email Address</label>
                        <input type="email" name="email" placeholder="you@example.com" required>
                    </div>
                    <div class="auth-field">
                        <div class="auth-field__row">
                            <label>Password</label>
                            <span class="auth-field__hint">Use your account password</span>
                        </div>
                        <input type="password" name="password" placeholder="Enter your password" required>
                    </div>
                    <button type="submit" class="auth-submit auth-submit--warm">Sign In</button>
                </form>

                <p class="auth-switch">
                    Need an account?
                    <a href="/ecommerce_app/public/register">Create one here</a>
                </p>
            </div>
        </section>
    </main>
</body>
</html>