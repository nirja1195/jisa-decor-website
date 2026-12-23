<?php
/**
 * Admin Login (/admin/login)
 */

declare(strict_types=1);

if (admin_user()) {
    redirect('/admin');
}

$loginError = flash_get('error');
if (is_post()) {
    require_csrf();
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    if ($email === '' || $password === '') {
        $loginError = 'Please enter both email and password.';
        set_old_input(['email' => $email]);
    } elseif (admin_login($email, $password)) {
        clear_old_input();
        redirect('/admin');
    } else {
        $loginError = 'Invalid admin email or password.';
        set_old_input(['email' => $email]);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login – Jisa Decor</title>
    <link rel="icon" href="<?= e(asset_url('assets/images/logo/favicon-32x32.png')) ?>" sizes="32x32">
    <link rel="stylesheet" href="<?= e(asset_url('assets/css/bootstrap.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset_url('assets/css/fontawesome-all.min.css')) ?>">
    <style>
        body {
            background: radial-gradient(circle at top right, rgba(240, 120, 0, 0.22), transparent 45%),
                        linear-gradient(135deg, #4D2711 0%, #3A1B0A 60%, #261005 100%);
            min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px;
            font-family: 'Segoe UI', system-ui, -apple-system, BlinkMacSystemFont, Roboto, sans-serif;
        }
        .login-card {
            width: 100%; max-width: 430px; background: #FFFCF8; border: 1px solid #EBDCCB;
            border-radius: 28px; padding: 38px 34px; box-shadow: 0 24px 60px rgba(0, 0, 0, 0.42);
            position: relative; overflow: hidden;
        }
        .login-logo-pill {
            display: inline-flex; align-items: center; justify-content: center;
            background: #FFF6EC; border: 1px solid #F3DEC8; border-radius: 999px; padding: 12px 24px;
        }
        .form-control { border-radius: 999px; border: 1px solid #DFD0C1; padding: 11px 18px; font-size: 14px; color: #211A16; }
        .form-control:focus { border-color: #F07800; box-shadow: 0 0 0 3px rgba(240, 120, 0, 0.16); }
        .form-check-input:checked { background-color: #F07800; border-color: #F07800; }
        .btn-jisa {
            background: linear-gradient(90deg, #F07800 0%, #E87500 100%); color: #fff; border: none;
            font-weight: 700; padding: 12px 20px; border-radius: 999px;
            box-shadow: 0 8px 20px rgba(240, 120, 0, 0.32); transition: all 0.2s ease;
        }
        .btn-jisa:hover { background: #49240F; color: #fff; transform: translateY(-1px); }
        .alert { border-radius: 16px; font-size: 13.5px; }
    </style>
</head>
<body>
<div class="login-card">
    <div class="text-center mb-4">
        <div class="login-logo-pill mb-3">
            <img src="<?= e(asset_url('assets/images/logo/logo.png')) ?>" alt="Jisa Decor" style="max-width: 155px;">
        </div>
        <h4 class="fw-bold mb-1" style="color:#211A16;">Admin Panel Login</h4>
        <p class="small text-muted mb-0">Sign in to manage JISA DECOR website &amp; CMS</p>
    </div>

    <?php if ($loginError): ?>
        <div class="alert alert-danger"><?= e($loginError) ?></div>
    <?php endif; ?>

    <form action="<?= e(route_url('/admin/login')) ?>" method="post">
        <?= csrf_field() ?>
        <div class="mb-3">
            <label class="form-label small fw-semibold">Email Address</label>
            <input type="email" name="email" class="form-control" value="<?= e(old('email')) ?>" placeholder="admin@jisadecor.com" required autofocus>
        </div>
        <div class="mb-3">
            <label class="form-label small fw-semibold">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
        </div>
        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" name="remember" id="remember">
            <label class="form-check-label small" for="remember">Remember me</label>
        </div>
        <button type="submit" class="btn btn-jisa w-100">
            <i class="fa-solid fa-right-to-bracket me-2"></i>Sign In
        </button>
    </form>
</div>
</body>
</html>
<?php clear_old_input(); ?>
