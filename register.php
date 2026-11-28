<?php
require_once __DIR__ . '/includes/config.php';

$pageTitle = 'Register - ' . SITE_NAME;
$bgImage   = 'https://i.pinimg.com/736x/ba/f6/29/baf629275e49653b0013ca5ecd4d0361.jpg';
$bodyClass = 'bg-light min-vh-100 d-flex align-items-center justify-content-center p-3';

$name            = '';
$email           = '';
$terms           = false;
$nameError       = '';
$emailError      = '';
$passwordError   = '';
$confirmError    = '';
$termsError      = '';
$registerMessage = '';
$messageClass    = '';
$isSuccess       = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name            = trim($_POST['full_name'] ?? '');
    $email           = trim($_POST['email'] ?? '');
    $password        = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    $terms           = isset($_POST['terms']);

    $valid = true;

    if ($name === '') {
        $nameError = 'Full name is required.';
        $valid     = false;
    } elseif (strlen($name) < 2) {
        $nameError = 'Please enter your full name.';
        $valid     = false;
    }

    if ($email === '') {
        $emailError = 'Email address is required.';
        $valid      = false;
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailError = 'Please enter a valid email address.';
        $valid      = false;
    } elseif (isset($_SESSION['registered_users'][strtolower($email)])) {
        $emailError = 'An account with this email already exists.';
        $valid      = false;
    }

    if ($password === '') {
        $passwordError = 'Password is required.';
        $valid         = false;
    } elseif (strlen($password) < 6) {
        $passwordError = 'Password must be at least 6 characters.';
        $valid         = false;
    }

    if ($confirmPassword === '') {
        $confirmError = 'Please confirm your password.';
        $valid        = false;
    } elseif ($password !== $confirmPassword) {
        $confirmError = 'Passwords do not match.';
        $valid        = false;
    }

    if (!$terms) {
        $termsError = 'Please agree to the Terms & Conditions.';
        $valid      = false;
    }

    if ($valid) {
        $_SESSION['registered_users'][strtolower($email)] = [
            'name'     => $name,
            'email'    => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ];

        $registerMessage = 'Registration successful!';
        $messageClass    = 'text-success fw-semibold';
        $isSuccess       = true;

        // Clear sticky form inputs after successful registration
        $name  = '';
        $email = '';
        $terms = false;
    } else {
        $registerMessage = 'Please correct the errors above.';
        $messageClass    = 'text-danger';
    }
}

require_once __DIR__ . '/includes/header.php';
?>

  <div class="card shadow-lg border-danger-subtle rounded-4 w-100" style="max-width: 480px;">

    <div class="card-header bg-danger text-white text-center py-4 rounded-top-4">
      <h2 class="h4 fw-bold mb-1"><?= e(SITE_NAME) ?></h2>
      <p class="small mb-0 opacity-75">Create a new account</p>
    </div>

    <div class="card-body p-4 p-sm-5 bg-white">

      <form id="registerForm" method="post" action="register.php" novalidate>

        <div class="mb-3">
          <label for="fullNameInput" class="form-label fw-semibold text-dark">
            Full Name
          </label>

          <input type="text"
                 name="full_name"
                 class="form-control border-danger-subtle<?= $nameError !== '' ? ' is-invalid' : '' ?>"
                 id="fullNameInput"
                 value="<?= e($name) ?>"
                 placeholder="Theresa Atienza">

          <div id="nameError" class="text-danger small mt-1"><?= e($nameError) ?></div>
        </div>

        <div class="mb-3">
          <label for="emailInput" class="form-label fw-semibold text-dark">
            Email Address
          </label>

          <input type="text"
                 name="email"
                 class="form-control border-danger-subtle<?= $emailError !== '' ? ' is-invalid' : '' ?>"
                 id="emailInput"
                 value="<?= e($email) ?>"
                 placeholder="theresa@example.com">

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
                 placeholder="Create a password">

          <div id="passwordError" class="text-danger small mt-1"><?= e($passwordError) ?></div>
        </div>

        <div class="mb-3">
          <label for="confirmPasswordInput" class="form-label fw-semibold text-dark">
            Confirm Password
          </label>

          <input type="password"
                 name="confirm_password"
                 class="form-control border-danger-subtle<?= $confirmError !== '' ? ' is-invalid' : '' ?>"
                 id="confirmPasswordInput"
                 placeholder="Re-enter your password">

          <div id="confirmError" class="text-danger small mt-1"><?= e($confirmError) ?></div>
        </div>

        <div class="mb-4 form-check">

          <input class="form-check-input<?= $termsError !== '' ? ' is-invalid' : '' ?>"
                 type="checkbox"
                 name="terms"
                 id="termsCheck"
                 <?= $terms ? 'checked' : '' ?>>

          <label class="form-check-label small text-muted" for="termsCheck">
            I agree to the
            <a href="#" class="text-danger text-decoration-none">
              Terms &amp; Conditions
            </a>
          </label>

          <div id="termsError" class="text-danger small mt-1"><?= e($termsError) ?></div>

        </div>

        <?php if ($registerMessage !== ''): ?>
          <div id="registerMessage" class="small mb-3 <?= e($messageClass) ?>">
            <?= e($registerMessage) ?>
            <?php if ($isSuccess): ?>
              <a href="login.php" class="text-danger fw-bold ms-1">Proceed to Login &rarr;</a>
            <?php endif; ?>
          </div>
        <?php endif; ?>

        <button type="submit"
                class="btn btn-danger w-100 py-2 fw-semibold shadow-sm">
          Register
        </button>

      </form>

    </div>

    <div class="card-footer bg-light text-center py-3 rounded-bottom-4 border-0">
      <div class="mb-1">
        <span class="small text-muted">Already have an account? </span>
        <a href="login.php"
           class="small text-danger fw-bold text-decoration-none">
          Sign In
        </a>
      </div>
      <a href="index.php" class="small text-secondary text-decoration-none">&larr; Back to Home</a>
    </div>

  </div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
