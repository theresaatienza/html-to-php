<?php
require_once __DIR__ . '/includes/config.php';

$pageTitle = SITE_NAME;
$bgImage   = 'https://i.pinimg.com/736x/ba/f6/29/baf629275e49653b0013ca5ecd4d0361.jpg';

$flashSuccess = $_SESSION['flash_success'] ?? '';
unset($_SESSION['flash_success']);

require_once __DIR__ . '/includes/header.php';
?>

  <div class="container-fluid min-vh-100 d-flex flex-column justify-content-between p-4" id="home">
    <div>
      <?php require_once __DIR__ . '/includes/navbar.php'; ?>

      <?php if ($flashSuccess !== ''): ?>
        <div class="alert alert-success alert-dismissible fade show mt-3 shadow-sm mx-auto" style="max-width: 800px;" role="alert">
          <?= e($flashSuccess) ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      <?php endif; ?>
    </div>

    <header class="text-center my-auto py-5 bg-white bg-opacity-75 rounded-4 shadow-sm p-4 mx-auto" style="max-width: 800px;">
      <?php if (!empty($_SESSION['user'])): ?>
        <p class="text-danger fw-semibold text-uppercase small mb-2">Logged in as <?= e($_SESSION['user']['email']) ?></p>
      <?php endif; ?>
      <h1 class="display-3 fw-bold text-danger"><?= e(SITE_NAME) ?></h1>
      <p class="lead fs-3 text-secondary"><?= e(SITE_TAGLINE) ?></p>
      <a class="btn btn-danger btn-lg mt-3 px-4 shadow-sm" href="#products">Explore Our Products</a>
    </header>

    <div></div>
  </div>

  <div class="container-fluid min-vh-100 d-flex flex-column justify-content-center p-4" id="products">
    <div class="container text-center">
      <h2 class="text-center display-5 fw-bold mb-5 text-danger bg-white bg-opacity-75 d-inline-block px-4 py-2 rounded-3 mx-auto">Our Products</h2>
      <div class="row g-4">
        <?php foreach ($products as $product): ?>
          <div class="col-md-4">
            <div class="card text-center h-100 shadow-sm border-danger">
              <div class="card-body d-flex flex-column justify-content-center p-4">
                <h3 class="card-title text-danger h4 mb-3"><?= e($product['title']) ?></h3>
                <p class="card-text text-muted"><?= e($product['description']) ?></p>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <div class="container-fluid min-vh-100 d-flex flex-column justify-content-between text-dark p-4" id="contact">
    <div></div>

    <div class="text-center py-5 bg-white bg-opacity-75 rounded-4 shadow-sm p-4 mx-auto" style="max-width: 600px;">
      <h2 class="display-4 fw-bold mb-4 text-danger">Contact Us</h2>
      <p class="fs-5 mb-2"><strong>Address:</strong> <?= e($contactInfo['address']) ?></p>
      <p class="fs-5 mb-2"><strong>Phone:</strong> <?= e($contactInfo['phone']) ?></p>
      <p class="fs-5 mb-4"><strong>Email:</strong> <?= e($contactInfo['email']) ?></p>
      <a class="btn btn-outline-danger btn-lg" href="#home">Back to Top</a>
    </div>

    <footer class="text-center py-3 border-top border-secondary-subtle bg-white bg-opacity-75 rounded-3">
      <p class="small text-muted mb-0">&copy; <?= date('Y') ?> <?= e(SITE_NAME) ?>. All rights reserved.</p>
    </footer>
  </div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
