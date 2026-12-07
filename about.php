<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
$pageTitle = 'About Us — ' . get_setting('restaurant_name', 'KarenderiaHub');
$activeNav = 'about';
require_once __DIR__ . '/includes/header.php';
?>
<div class="kh-card p-4 p-lg-5 mb-4">
    <div class="row align-items-center g-4">
        <div class="col-lg-7">
            <span class="badge rounded-pill text-bg-warning mb-2">Our Story</span>
            <h1 class="fw-bold mb-3">Bringing Neighborhood Karenderia Warmth Online</h1>
            <p class="text-muted">
                <?= e(get_setting('restaurant_name', 'KarenderiaHub')) ?> started with a simple mission: serve honest, affordable, freshly cooked Filipino home-style meals (<em>lutong bahay</em>) every single day without compromising food safety, cleanliness, or convenience.
            </p>
            <p class="text-muted mb-0">
                From early-morning Silog breakfasts to hearty Adobo and Sinigang lunches, our kitchen tracks ingredient freshness daily and prepares every online and walk-in order with care.
            </p>
        </div>
        <div class="col-lg-5 text-center">
            <img src="<?= e(url('assets/images/feast.jpg')) ?>" alt="KarenderiaHub Kitchen" class="img-fluid rounded-4 shadow" style="max-height:300px;object-fit:cover;">
        </div>
    </div>
</div>
<div class="row g-4">
    <div class="col-md-4">
        <div class="kh-card p-4 h-100">
            <i class="bi bi-heart-pulse-fill fs-2 text-danger mb-2 d-block"></i>
            <h5 class="fw-bold">Fresh Ingredients Daily</h5>
            <p class="small text-muted mb-0">Every dish is mapped to tracked kitchen ingredients so we cook fresh batches and never oversell out-of-stock items.</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="kh-card p-4 h-100">
            <i class="bi bi-wallet2 fs-2 text-warning-emphasis mb-2 d-block"></i>
            <h5 class="fw-bold">Sulit Everyday Pricing</h5>
            <p class="small text-muted mb-0">Honest Philippine Peso pricing from budget bowls starting at ₱69 to sharing-size ulam platters.</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="kh-card p-4 h-100">
            <i class="bi bi-shield-check fs-2 text-success mb-2 d-block"></i>
            <h5 class="fw-bold">Safe &amp; Transparent Orders</h5>
            <p class="small text-muted mb-0">Track your meal live from Pending to Ready for Pickup or Out for Delivery, with verified GCash or Cash payments.</p>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
