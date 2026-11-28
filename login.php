<?php
require_once __DIR__ . '/includes/config.php';

$pageTitle = 'Login - ' . SITE_NAME;
$bgImage   = 'https://i.pinimg.com/736x/ba/f6/29/baf629275e49653b0013ca5ecd4d0361.jpg';
$bodyClass = 'bg-light min-vh-100 d-flex align-items-center justify-content-center p-3';

$email         = $_COOKIE['remembered_email'] ?? '';
$remember      = isset($_COOKIE['remembered_email']);
$emailError    = '';
$passwordError = '';
$loginMessage  = '';
$messageClass  = '';

// Display optional flash message (e.g., after logout)
if (!empty($_SESSION['flash_message'])) {
    $loginMessage = $_SESSION['flash_message'];
    $messageClass = ($_SESSION['flash_type'] ?? '') === 'success' ? 'text-success fw-semibold' : 'text-danger';
    unset($_SESSION['flash_message'], $_SESSION['flash_type']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember_me']);

    $valid = true;

    if ($email === '') {
        $emailError = 'Email address is required.';
        $valid      = false;
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailError = 'Please enter a valid email address.';
        $valid      = false;
    }

    if ($password === '') {
        $passwordError = 'Password is required.';
        $valid         = false;
    } elseif (strlen($password) < 6) {
        $passwordError = 'Password must be at least 6 characters.';
        $valid         = false;
    }

    if ($valid) {
        $emailKey   = strtolower($email);
        $userRecord = $_SESSION['registered_users'][$emailKey] ?? null;

        if ($userRecord && password_verify($password, $userRecord['password'])) {
            session_regenerate_id(true);
            $_SESSION['user'] = [
                'name'  => $userRecord['name'],
                'email' => $userRecord['email'],
            ];

            if ($remember) {
                setcookie('remembered_email', $email, time() + (86400 * 30), '/');
            } else {
                setcookie('remembered_email', '', time() - 3600, '/');
            }

            $_SESSION['flash_success'] = 'Login successful! Welcome back, ' . $userRecord['name'] . '!';
            header('Location: landing.php');
            exit;
        } elseif (!$userRecord) {
            $loginMessage = 'Account not found. Please Sign Up first (or try admin@rmlconstructionsupply.com / admin123).';
            $messageClass = 'text-danger';
        } else {
            $passwordError = 'Incorrect password.';
            $loginMessage  = 'Invalid email or password.';
            $messageClass  = 'text-danger';
        }
    } else {
        $loginMessage = 'Please correct the errors above.';
        $messageClass = 'text-danger';
    }
}

require_once __DIR__ . '/includes/header.php';
?>

  <div class="card shadow-lg border-danger-subtle rounded-4 w-100" style="max-width: 420px;">

    <div class="card-header bg-danger text-white text-center py-4 rounded-top-4">
      <h2 class="h4 fw-bold mb-1"><?= e(SITE_NAME) ?></h2>
      <p class="small mb-0 opacity-75">Sign in to your account</p>
    </div>

    <div class="card-body p-4 p-sm-5 bg-white">

      <form id="loginForm" method="post" action="login.php" novalidate>

        <div class="mb-3">
          <label for="emailInput" class="form-label fw-semibold text-dark">
            Email Address
          </label>

          <input type="text"
                 name="email"
                 class="form-control border-danger-subtle<?= $emailError !== '' ? ' is-invalid' : '' ?>"
                 id="emailInput"
                 value="<?= e($email) ?>"
                 placeholder="name@example.com">

          <div id="emailError" class="text-danger small mt-1"><?= e($emailError) ?></div>
        </div>

        <div class="mb-3">
          <label for="passwordInput" class="form-label fw-semibold text-dark">
            Password
          </label>

          <input type="password"
                 name="password"
                 class="form-control border-danger-subtle<?= $passwordError !== '' ? ' is-invalid' : '' ?>"
                 id="passwordInput"
                 placeholder="Enter your password">

          <div id="passwordError" class="text-danger small mt-1"><?= e($passwordError) ?></div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4">

          <div class="form-check">
            <input class="form-check-input"
                   type="checkbox"
                   name="remember_me"
                   id="rememberMe"
                   <?= $remember ? 'checked' : '' ?>>

            <label class="form-check-label small text-muted" for="rememberMe">
              Remember me
            </label>
          </div>

          <a href="#"
             class="small text-danger text-decoration-none fw-semibold">
            Forgot password?
          </a>

        </div>

        <?php if ($loginMessage !== ''): ?>
          <div id="loginMessage" class="small mb-3 <?= e($messageClass) ?>"><?= e($loginMessage) ?></div>
        <?php endif; ?>

        <button type="submit"
                class="btn btn-danger w-100 py-2 fw-semibold shadow-sm">
          Login
        </button>

      </form>

    </div>

    <div class="card-footer bg-light text-center py-3 rounded-bottom-4 border-0">
      <div class="mb-1">
        <span class="small text-muted">Don't have an account? </span>
        <a href="register.php"
           class="small text-danger fw-bold text-decoration-none">
          Sign Up
        </a>
      </div>
      <a href="index.php" class="small text-secondary text-decoration-none">&larr; Back to Home</a>
    </div>

  </div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
