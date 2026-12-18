<?php
define('SKIP_ADMIN_AUTH', true);
require_once __DIR__ . '/auth_check.php';

if (isAdminLoggedIn()) {
    header('Location: index.php');
    exit;
}

$error = '';
$username = '';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = (string)($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $error = 'Please enter both username and password.';
    } else {
        try {
            $db = getDb();
            ensureAdminUsersTable($db);

            $stmt = $db->prepare("SELECT * FROM admin_users WHERE username = ? LIMIT 1");
            $stmt->execute([$username]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_id']        = (int)$user['id'];
                $_SESSION['admin_username']  = $user['username'];

                header('Location: index.php');
                exit;
            } else {
                $error = 'Invalid username or password.';
            }
        } catch (Exception $e) {
            $error = 'Unable to sign in right now. Please check your database connection.';
        }
    }
}

$navBrand  = getSetting('nav_brand', 'Jaymie Margaret');
$heroImage = getSetting('hero_image', 'profile.png');
$logoutMsg = getFlash('auth');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - <?= e($navBrand) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,700&family=IBM+Plex+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="admin_style.css">
    <style>
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }
        .login-wrap {
            width: 100%;
            max-width: 420px;
        }
        .login-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 32px;
        }
        .login-head {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 24px;
        }
        .login-avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--primary);
        }
        .login-title {
            font-size: 1.45rem;
            line-height: 1.15;
        }
        .login-sub {
            font-size: 0.88rem;
            color: var(--text-secondary);
            margin-top: 2px;
        }
        .login-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-top: 8px;
        }
        .back-link {
            color: var(--text-secondary);
            text-decoration: none;
            font-size: 0.88rem;
        }
        .back-link:hover {
            color: var(--primary);
        }
    </style>
</head>
<body>
    <div class="login-wrap">
        <div class="login-card">
            <div class="login-head">
                <img src="<?= e(assetUrl($heroImage, '../')) ?>" alt="<?= e($navBrand) ?>" class="login-avatar" onerror="this.src='../profile.png'">
                <div>
                    <h1 class="login-title">Admin Login</h1>
                    <p class="login-sub"><?= e($navBrand) ?> Portfolio Manager</p>
                </div>
            </div>

            <?php if ($logoutMsg): ?>
                <div class="alert alert-success">
                    <span><?= e($logoutMsg['message']) ?></span>
                </div>
            <?php endif; ?>

            <?php if ($error !== ''): ?>
                <div class="alert alert-danger">
                    <span><?= e($error) ?></span>
                </div>
            <?php endif; ?>

            <form action="login.php" method="POST" autocomplete="on">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" class="form-control" value="<?= e($username) ?>" placeholder="Enter username" required autofocus>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Enter password" required>
                </div>

                <div class="login-actions">
                    <a href="../index.php" class="back-link">Back to portfolio</a>
                    <button type="submit" class="btn btn-primary">Sign in</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
