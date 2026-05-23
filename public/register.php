<?php
// =============================================================
// public/register.php
// =============================================================
defined('UMDC_APP') or define('UMDC_APP', true);

require_once __DIR__ . '/../Config/security.php';

umdc_session_start();
setSecureHeaders();

// Already logged in — no need to register again
if (isLoggedIn()) {
    header('Location: /public/login.php');
    exit;
}

$csrf = csrf_token();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account - UMDC</title>
    <link rel="stylesheet" href="/assets/css/auth-pages.css">
    <style>
        .role-toggle {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
            background: #f5f5f5;
            padding: 0.5rem;
            border-radius: 60px;
        }
        .role-option {
            flex: 1;
            text-align: center;
            padding: 0.75rem;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 500;
            color: #666;
        }
        .role-option.active {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            color: #667eea;
        }
        .role-option.org.active { color: #f5576c; }
        .name-row { display: flex; gap: 1rem; }
        .name-row .input-group { flex: 1; }
        .register-btn.org-btn {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="visual-panel user-theme" id="visualPanel">
            <div class="icon-container">
                <div class="main-icon" id="panelIcon">🫂</div>
                <h1 class="role-title" id="panelTitle">Join as a Donor</h1>
                <p class="role-description" id="panelDescription">
                    Make a difference today. Support causes you care about and track your impact.
                </p>
            </div>
        </div>

        <div class="form-panel">
            <div class="form-container">
                <div class="logo">UMDC <span>Platform</span></div>
                <h2>Create account</h2>
                <p class="subtitle">Join our community of changemakers</p>

                <form method="POST" action="/Auth/register.php" id="registerForm">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">

                    <div class="role-toggle">
                        <div class="role-option active" data-role="user" id="userToggle">
                            🙋‍♂️ Individual
                        </div>
                        <div class="role-option" data-role="organization" id="orgToggle">
                            🏢 Organization
                        </div>
                    </div>

                    <div class="name-row">
                        <div class="input-group">
                            <input type="text" name="first_name" placeholder="First Name" required>
                        </div>
                        <div class="input-group">
                            <input type="text" name="last_name" placeholder="Last Name" required>
                        </div>
                    </div>

                    <div class="input-group">
                        <input type="email" name="email" placeholder="Email address" required>
                    </div>

                    <div class="input-group">
                        <input type="password" name="password" id="password"
                               placeholder="Password (min. 8 characters)" required>
                        <div class="password-strength" id="strengthBar"></div>
                        <div class="strength-text" id="strengthText"></div>
                    </div>

                    <div class="input-group">
                        <input type="password" name="confirm_password" id="confirmPassword"
                               placeholder="Confirm password" required>
                    </div>

                    <input type="hidden" name="role" id="roleInput" value="user">

                    <button type="submit" class="register-btn" id="registerBtn">
                        Create account →
                    </button>
                </form>

                <p class="login-link">
                    Already have an account? <a href="/public/login.php">Sign in</a>
                </p>
            </div>
        </div>
    </div>

    <script src="/assets/js/auth-pages.js"></script>

    <script>
        const userToggle  = document.getElementById('userToggle');
        const orgToggle   = document.getElementById('orgToggle');
        const registerBtn = document.getElementById('registerBtn');

        function setUserTheme() {
            document.getElementById('visualPanel').className = 'visual-panel user-theme';
            document.getElementById('panelIcon').textContent        = '🫂';
            document.getElementById('panelTitle').textContent       = 'Join as a Donor';
            document.getElementById('panelDescription').textContent =
                'Make a difference today. Support causes you care about and track your impact.';
            userToggle.classList.add('active');
            orgToggle.classList.remove('active', 'org');
            document.getElementById('roleInput').value = 'user';
            registerBtn.classList.remove('org-btn');
        }

        function setOrgTheme() {
            document.getElementById('visualPanel').className = 'visual-panel org-theme';
            document.getElementById('panelIcon').textContent        = '🏢';
            document.getElementById('panelTitle').textContent       = 'Join as an Organization';
            document.getElementById('panelDescription').textContent =
                'Create campaigns, receive donations, and amplify your cause with transparency.';
            orgToggle.classList.add('active', 'org');
            userToggle.classList.remove('active');
            document.getElementById('roleInput').value = 'organization';
            registerBtn.classList.add('org-btn');
        }

        userToggle.addEventListener('click', setUserTheme);
        orgToggle.addEventListener('click', setOrgTheme);
    </script>
</body>
</html>
