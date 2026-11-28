<?php
$currentUser = $_SESSION['user'] ?? null;
?>
<!-- Navigation Bar -->
<nav class="navbar navbar-expand-lg bg-danger navbar-dark rounded shadow-sm px-3">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold text-white" href="index.php"><?= e(SITE_NAME) ?></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto fw-semibold align-items-lg-center gap-lg-2">
        <li class="nav-item"><a class="nav-link active text-white" href="#home">Home</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="#products">Products</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="#contact">Contact</a></li>
        <?php if ($currentUser): ?>
          <li class="nav-item ms-lg-2">
            <span class="badge bg-light text-danger px-3 py-2">Welcome, <?= e($currentUser['name']) ?></span>
          </li>
          <li class="nav-item">
            <a class="btn btn-outline-light btn-sm fw-semibold ms-lg-1 mt-2 mt-lg-0" href="logout.php">Logout</a>
          </li>
        <?php else: ?>
          <li class="nav-item ms-lg-2">
            <a class="nav-link text-white" href="login.php">Login</a>
          </li>
          <li class="nav-item">
            <a class="btn btn-light text-danger btn-sm fw-bold px-3 mt-2 mt-lg-0" href="register.php">Sign Up</a>
          </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
