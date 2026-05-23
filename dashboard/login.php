<?php
session_start();

if (isset($_SESSION['user'])) {
    header('Location: dashboard.php');
    exit;
}

require __DIR__ . '/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']    ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($email === '' || $password === '') {
        $error = 'Please enter your email and password.';
    } else {
        try {
            $stmt = db()->prepare(
                'SELECT u.user_id, u.first_name, u.last_name, u.email,
                        u.password_hash, u.status, r.role_name
                   FROM users u
                   JOIN roles r ON r.role_id = u.role_id
                  WHERE u.email = ?
                  LIMIT 1'
            );
            $stmt->execute([$email]);
            $row = $stmt->fetch();

            if ($row && password_verify($password, $row['password_hash'])) {
                if ($row['status'] !== 'active') {
                    $error = 'Your account is suspended or banned.';
                } else {
                    session_regenerate_id(true);
                    $_SESSION['user'] = [
                        'id'    => (int) $row['user_id'],
                        'name'  => $row['first_name'] . ' ' . $row['last_name'],
                        'email' => $row['email'],
                        'role'  => $row['role_name'],
                    ];
                    audit((int)$row['user_id'], 'login');
                    match ($row['role_name']) {
                        'admin'        => header('Location: dashboard.php'),
                        'organization' => header('Location: dashboard.php'),
                        default        => header('Location: user.php'),
                    };
                    exit;
                }
            } else {
                $error = 'Invalid email or password.';
            }
        } catch (Throwable $e) {
            $error = 'Database error: ' . htmlspecialchars($e->getMessage());
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>UMDC — Login</title>
  <link rel="stylesheet" href="style.css" />
  <style>
    body { display:flex; align-items:center; justify-content:center; min-height:100vh; background:var(--bg-base); }
    .login-wrap { width:100%; max-width:400px; padding:24px; }
    .login-logo { display:flex; align-items:center; gap:12px; justify-content:center; margin-bottom:32px; }
    .login-logo .logo-icon { width:48px; height:48px; font-size:18px; }
    .login-logo strong { font-size:22px; font-family:var(--font-display); }
    .login-logo span { font-size:13px; color:var(--text-muted); }
    .login-card { background:var(--bg-card); border:1px solid var(--border); border-radius:var(--radius-lg); padding:32px; }
    .login-card h2 { font-size:20px; font-weight:700; margin-bottom:6px; font-family:var(--font-display); }
    .login-card p  { font-size:13px; color:var(--text-secondary); margin-bottom:28px; }
    .form-group { margin-bottom:18px; }
    .form-group label { display:block; font-size:13px; font-weight:600; color:var(--text-secondary); margin-bottom:7px; }
    .form-group input {
      width:100%; background:var(--bg-base); border:1px solid var(--border);
      border-radius:var(--radius-sm); color:var(--text-primary);
      font-family:var(--font-sans); font-size:14px; padding:10px 14px;
      transition:border-color 0.18s; box-sizing:border-box;
    }
    .form-group input:focus { outline:none; border-color:var(--accent); }
    .form-group input::placeholder { color:var(--text-muted); }
    .btn-login { width:100%; padding:11px; font-size:14px; justify-content:center; margin-top:6px; cursor:pointer; }
    .error-box { background:#1a0808; border:1px solid #ef4444; border-radius:8px; padding:10px 14px; margin-bottom:16px; font-size:13px; color:#f87171; }
  </style>
</head>
<body>
  <div class="login-wrap">
    <div class="login-logo">
      <div class="logo-icon">UM</div>
      <div class="logo-text"><strong>UMDC</strong><span>Admin Panel</span></div>
    </div>
    <div class="login-card">
      <h2>Welcome back</h2>
      <p>Sign in to your account to continue.</p>
      <?php if ($error): ?>
        <div class="error-box"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>
      <form method="POST" action="login.php">
        <div class="form-group">
          <label for="email">Email</label>
          <input type="email" id="email" name="email"
                 value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                 placeholder="you@example.com" autocomplete="email" required />
        </div>
        <div class="form-group">
          <label for="password">Password</label>
          <input type="password" id="password" name="password"
                 placeholder="••••••••" autocomplete="current-password" required />
        </div>
        <button type="submit" class="btn btn-primary btn-login">Sign In</button>
      </form>
    </div>
  </div>
</body>
</html>
