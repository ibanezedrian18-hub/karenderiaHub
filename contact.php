<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $name = trim((string)($_POST['name'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $message = trim((string)($_POST['message'] ?? ''));

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($message) < 10) {
        set_flash('danger', 'Please provide your name, a valid email address, and a message of at least 10 characters.');
    } else {
        log_audit('contact_inquiry', "Customer inquiry submitted by {$email}", 'contact', null);
        set_flash('success', 'Thank you, ' . $name . '! Your message has been received by our team.');
        redirect('contact.php');
    }
}

$pageTitle = 'Contact Us — ' . get_setting('restaurant_name', 'KarenderiaHub');
$activeNav = 'contact';
require_once __DIR__ . '/includes/header.php';
?>
<div class="row g-4">
    <div class="col-lg-5">
        <div class="kh-card p-4 h-100">
            <h1 class="h3 fw-bold mb-3">Get in Touch</h1>
            <p class="text-muted small mb-4">Questions about bulk food trays, delivery coverage, or GCash verification? Reach out to our kitchen team.</p>
            <div class="d-grid gap-3 small">
                <div>
                    <div class="fw-bold"><i class="bi bi-geo-alt-fill text-danger me-2"></i>Address</div>
                    <div class="text-muted"><?= e(get_setting('restaurant_address', '143 Mabini St., Brgy. San Antonio, Quezon City')) ?></div>
                </div>
                <div>
                    <div class="fw-bold"><i class="bi bi-telephone-fill text-warning-emphasis me-2"></i>Phone</div>
                    <div class="text-muted"><?= e(get_setting('restaurant_phone', '+63 917 555 0143')) ?></div>
                </div>
                <div>
                    <div class="fw-bold"><i class="bi bi-envelope-fill text-primary me-2"></i>Email</div>
                    <div class="text-muted"><?= e(get_setting('restaurant_email', 'hello@karenderiahub.local')) ?></div>
                </div>
                <div>
                    <div class="fw-bold"><i class="bi bi-clock-fill text-success me-2"></i>Opening Hours</div>
                    <div class="text-muted"><?= e(get_setting('opening_hours', 'Mon - Sat: 6:00 AM - 9:00 PM | Sun: 7:00 AM - 8:00 PM')) ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="kh-card p-4">
            <h2 class="h4 fw-bold mb-3">Send Us a Message</h2>
            <form method="post" action="<?= e(url('contact.php')) ?>" novalidate>
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="contactName">Your Name</label>
                    <input type="text" class="form-control kh-form-control" id="contactName" name="name" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="contactEmail">Email Address</label>
                    <input type="email" class="form-control kh-form-control" id="contactEmail" name="email" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="contactMsg">Message</label>
                    <textarea class="form-control kh-form-control" id="contactMsg" name="message" rows="4" required></textarea>
                </div>
                <button type="submit" class="btn btn-kh-primary px-4">Send Message</button>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
