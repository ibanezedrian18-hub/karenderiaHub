<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/onboarding.php';

$pdo = get_db();
$categories = $pdo->query(
    'SELECT c.name, c.slug,
            (SELECT p.slug FROM products p WHERE p.category_id = c.id AND p.deleted_at IS NULL ORDER BY p.is_available DESC, p.is_featured DESC, p.id ASC LIMIT 1) AS dish_slug,
            (SELECT pi.image_path FROM products p INNER JOIN product_images pi ON pi.product_id = p.id
              WHERE p.category_id = c.id AND p.deleted_at IS NULL
              ORDER BY p.is_available DESC, p.is_featured DESC, p.id ASC, pi.is_primary DESC, pi.id ASC LIMIT 1) AS image_path,
            (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id AND p.deleted_at IS NULL AND p.is_available = 1) AS dish_count
     FROM categories c WHERE c.is_active = 1 ORDER BY c.sort_order ASC, c.name ASC'
)->fetchAll();

$featuredStmt = $pdo->query(
    'SELECT p.*, c.name AS category_name,
            (SELECT pi.image_path FROM product_images pi WHERE pi.product_id = p.id ORDER BY pi.is_primary DESC, pi.id ASC LIMIT 1) AS image_path
     FROM products p
     INNER JOIN categories c ON c.id = p.category_id
     WHERE p.deleted_at IS NULL AND p.is_featured = 1
     ORDER BY p.is_available DESC, p.id ASC
     LIMIT 4'
);
$featuredProducts = $featuredStmt->fetchAll();

$popularStmt = $pdo->query(
    'SELECT p.*, c.name AS category_name,
            (SELECT pi.image_path FROM product_images pi WHERE pi.product_id = p.id ORDER BY pi.is_primary DESC, pi.id ASC LIMIT 1) AS image_path
     FROM products p
     INNER JOIN categories c ON c.id = p.category_id
     WHERE p.deleted_at IS NULL AND p.is_popular = 1
     ORDER BY p.is_available DESC, p.id ASC
     LIMIT 8'
);
$popularProducts = $popularStmt->fetchAll();

$pageTitle = get_setting('restaurant_name', 'KarenderiaHub') . ' — Lutong Bahay Food Ordering';
$activeNav = 'home';
$storeHours = get_setting('opening_hours', 'Mon - Sat: 6:00 AM - 9:00 PM | Sun: 7:00 AM - 8:00 PM');
$storeAddress = get_setting('restaurant_address', '143 Mabini St., Brgy. San Antonio, Quezon City');

$khFullBleed = true;   // page draws its own full-width sections
$khNavOverlay = true;  // transparent navbar over the hero
require_once __DIR__ . '/includes/header.php';
$storeName = get_setting('restaurant_name', 'KarenderiaHub');
?>

<?php
$heroBg = url('assets/images/stall-hero.jpg');
$hoursFirst = trim(explode('|', (string)$storeHours)[0]);
?>

<!-- Hero -->
<section class="sf-hero" style="--sf-hero-bg:url('<?= e($heroBg) ?>');">
    <div class="sf-hero-bg" aria-hidden="true"></div>
    <div class="container">
        <div class="sf-hero-inner">
            <span class="sf-eyebrow">Lutong bahay, cooked fresh</span>
            <h1>Home cooking, <em>served with heart.</em></h1>
            <p class="lead">Your favorite Filipino dishes, straight from our counter to your table. Order online for pickup or delivery.</p>
            <form class="shop-search" data-tour="search" method="get" action="<?= e(url('customer/menu.php')) ?>" role="search">
                <i class="bi bi-search" aria-hidden="true"></i>
                <input type="search" name="q" placeholder="Search adobo, sisig, halo-halo..." aria-label="Search dishes" autocomplete="off">
                <button type="submit">Find food</button>
            </form>
            <div class="sf-hero-links">
                <a class="sf-pill" href="<?= e(url('customer/menu.php')) ?>"><i class="bi bi-book-half"></i> See the full menu</a>
                <a class="sf-pill" href="<?= e(url('customer/orders.php')) ?>"><i class="bi bi-truck"></i> Track my order</a>
            </div>
        </div>
    </div>
</section>

<div class="container sf-info">
    <div class="sf-info-card">
        <div class="sf-info-item"><i class="bi bi-clock-history"></i><div><strong>Open today</strong><span><?= e($hoursFirst) ?></span></div></div>
        <div class="sf-info-item"><i class="bi bi-bag-check"></i><div><strong>Pickup or delivery</strong><span>Collect at the counter or have it brought over</span></div></div>
        <div class="sf-info-item"><i class="bi bi-wallet2"></i><div><strong>Cash or GCash</strong><span>Pay the way that suits you</span></div></div>
    </div>
</div>

<div class="container">

<!-- Categories -->
<section class="sf-section sf-reveal">
    <div class="sf-head">
        <div><span class="sf-eyebrow">The menu</span><h2>Browse by category</h2></div>
        <a class="sf-link" href="<?= e(url('customer/menu.php')) ?>">All dishes <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="shop-cats" data-tour="categories">
        <?php foreach ($categories as $cat): ?>
            <a class="shop-cat" href="<?= e(url('customer/menu.php?category=' . urlencode($cat['slug']))) ?>">
                <img src="<?= e(dish_photo($cat['dish_slug'] ?? null, $cat['image_path'] ?? null)) ?>" alt="" loading="lazy">
                <span class="shop-cat-label">
                    <strong><?= e($cat['name']) ?></strong>
                    <small><?= (int)$cat['dish_count'] ?> available</small>
                </span>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<?php if (!empty($featuredProducts)): ?>
<section class="sf-section sf-reveal">
    <div class="sf-head">
        <div><span class="sf-eyebrow">Chef's choice</span><h2>Today's picks</h2></div>
        <span class="shop-sub">Kitchen favorites</span>
    </div>
    <div class="dish-grid">
        <?php foreach ($featuredProducts as $prod): $cardTag = 'Featured'; require __DIR__ . '/includes/dish_card.php'; endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- Our story -->
<section class="sf-section sf-reveal">
    <div class="sf-story">
        <div class="sf-story-photo">
            <img src="<?= e(url('assets/images/stall-story.jpg')) ?>" alt="Our counter with fresh bananas, eggs and trays of home-cooked dishes" loading="lazy">
        </div>
        <div>
            <span class="sf-eyebrow">Our story</span>
            <h2>A real karenderia, now at your fingertips.</h2>
            <p>Every day the trays go out on our counter, full of the dishes you grew up with. Now you can order that same food from your phone and skip the line.</p>
            <ul class="sf-values">
                <li><i class="bi bi-fire"></i><div><strong>Cooked fresh, every day</strong><span>Small batches, served hot from the pot.</span></div></li>
                <li><i class="bi bi-heart"></i><div><strong>Familiar, honest flavors</strong><span>Home-style recipes without the fuss.</span></div></li>
                <li><i class="bi bi-phone"></i><div><strong>Easy to order</strong><span>Pick, pay and track your order in minutes.</span></div></li>
            </ul>
            <a href="<?= e(url('about.php')) ?>" class="btn btn-kh-outline">More about us</a>
        </div>
    </div>
</section>

<?php if (!empty($popularProducts)): ?>
<section class="sf-section sf-reveal">
    <div class="sf-head">
        <div><span class="sf-eyebrow">Regulars' favorites</span><h2>Most ordered</h2></div>
        <a class="sf-link" href="<?= e(url('customer/menu.php?sort=popular')) ?>">See all <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="dish-row">
        <?php foreach ($popularProducts as $prod): $cardTag = 'Popular'; require __DIR__ . '/includes/dish_card.php'; endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- How it works -->
<section class="sf-section sf-reveal">
    <div class="sf-head"><div><span class="sf-eyebrow">Simple as 1, 2, 3</span><h2>How ordering works</h2></div></div>
    <ol class="sf-steps">
        <li><b>1</b><strong>Pick your dishes</strong><p>Browse the menu and tap Add on anything you like.</p></li>
        <li><b>2</b><strong>Choose pickup or delivery</strong><p>Pay with cash, or send a GCash reference at checkout.</p></li>
        <li><b>3</b><strong>Track it live</strong><p>Follow your order from the kitchen to your door.</p></li>
    </ol>
</section>
</div>

<!-- Visit us -->
<section class="sf-visit" style="--sf-hero-bg:url('<?= e($heroBg) ?>');">
    <div class="sf-visit-bg" aria-hidden="true"></div>
    <div class="container">
        <span class="sf-eyebrow">Come hungry</span>
        <h2>Visit us at the counter</h2>
        <p><i class="bi bi-geo-alt-fill"></i><?= e($storeAddress) ?></p>
        <p><i class="bi bi-clock-fill"></i><?= e($storeHours) ?></p>
        <div class="sf-visit-actions">
            <a class="sf-btn-light" href="<?= e(url('customer/menu.php')) ?>"><i class="bi bi-bag-heart"></i> Order now</a>
            <a class="sf-btn-ghost" href="<?= e(url('contact.php')) ?>"><i class="bi bi-signpost-split"></i> Get directions</a>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/cart_bar.php'; ?>
<?php
// First-run welcome guide for customers (once), or on demand via ?tour=1
if ($user && $user['role_slug'] === 'customer'
    && (!empty($_GET['tour']) || onboarding_needed($pdo, (int)$user['id']))) {
    require __DIR__ . '/includes/onboarding_ui.php';
}
?>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
