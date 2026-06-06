<?php
// 1. Initialize session and include header frame
require_once 'includes/header.php';

// Check current user state
$is_logged_in = isset($_SESSION['user_id']);
$user_role    = $_SESSION['user_role'] ?? '';
$user_name    = $_SESSION['full_name'] ?? '';
?>

<!-- Hero Banner Section -->
<div class="p-4 p-md-5 mb-4 rounded text-body-emphasis bg-white border border-light shadow-sm">
    <div class="col-md-8 px-0">
        <h1 class="display-4 fw-bold text-primary">Vaal Ke Italy</h1>
        <p class="lead my-3 text-muted">The reliable digital marketplace designed specifically for informal traders, home businesses, and shoppers across the Vaal Triangle township economies.</p>
        
        <div class="mt-4">
            <?php if (!$is_logged_in): ?>
                <a href="signup.php" class="btn btn-primary btn-lg px-4 me-md-2 fw-bold shadow-sm">Start Selling</a>
                <a href="listings/browse.php" class="btn btn-outline-secondary btn-lg px-4">Browse Goods</a>
            <?php else: ?>
                <p class="fs-5">Welcome back, <strong class="text-dark"><?php echo htmlspecialchars($user_name); ?></strong>!</p>
                <?php if ($user_role === 'Seller'): ?>
                    <a href="listings/create.php" class="btn btn-warning btn-lg px-4 fw-bold shadow-sm"><i class="bi bi-plus-circle me-2"></i>Post a New Listing</a>
                <?php else: ?>
                    <a href="listings/browse.php" class="btn btn-primary btn-lg px-4 fw-bold shadow-sm">Explore Active Marketplace</a>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="row g-4 py-3 row-cols-1 row-cols-md-3">
    <div class="col d-flex align-items-start">
        <div class="icon-square text-body-emphasis bg-body-secondary d-inline-flex align-items-center justify-content-center fs-4 flex-shrink-0 me-3 rounded p-2 text-primary">
            <i class="bi bi-shield-check fs-3"></i>
        </div>
        <div>
            <h4 class="fw-bold mb-2">Verified Profiles</h4>
            <p class="text-muted small">We look to stamp out unstructured marketplace fraud through a secure identity verification layer for our informal traders.</p>
        </div>
    </div>
    
    <div class="col d-flex align-items-start">
        <div class="icon-square text-body-emphasis bg-body-secondary d-inline-flex align-items-center justify-content-center fs-4 flex-shrink-0 me-3 rounded p-2 text-success">
            <i class="bi bi-wallet2 fs-3"></i>
        </div>
        <div>
            <h4 class="fw-bold mb-2">Structured Transactions</h4>
            <p class="text-muted small">Say goodbye to unpredictable WhatsApp arrangements. Log, track, and close your buy/sell agreements safely.</p>
        </div>
    </div>
    
    <div class="col d-flex align-items-start">
        <div class="icon-square text-body-emphasis bg-body-secondary d-inline-flex align-items-center justify-content-center fs-4 flex-shrink-0 me-3 rounded p-2 text-warning">
            <i class="bi bi-geo-alt fs-3"></i>
        </div>
        <div>
            <h4 class="fw-bold mb-2">Purely Local Trade</h4>
            <p class="text-muted small">Built to retain and grow financial velocity directly within Sebokeng, Evaton, Sharpeville, and the broader Vaal region.</p>
        </div>
    </div>
</div>

<hr class="my-5 text-muted opacity-25">

<!-- Quick Tutorial Info Section -->
<div class="row align-items-center g-lg-5 py-2">
    <div class="col-lg-7 text-center text-lg-start">
        <h2 class="display-6 fw-bold lh-1 text-body-emphasis mb-3">How C2C Trading Works Here</h2>
        <p class="col-lg-10 text-muted">Local sellers get a structured, professional profile page to display catalog listings. Buyers can easily discover hidden community products, review transparent pricing, and purchase safely without relying on unsafe external links.</p>
    </div>
    <div class="col-md-10 mx-auto col-lg-5">
        <div class="p-4 border rounded-3 bg-white shadow-sm">
            <h5 class="fw-bold text-center mb-3">Marketplace Operations</h5>
            <ul class="list-group list-group-flush small">
                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                    <span>1. Register specialized Profile</span>
                    <span class="badge bg-primary rounded-pill">Sellers & Buyers</span>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                    <span>2. Build detailed item catalog</span>
                    <span class="badge bg-warning text-dark rounded-pill">Sellers Only</span>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                    <span>3. Locate & claim local orders</span>
                    <span class="badge bg-success rounded-pill">Buyers Only</span>
                </li>
            </ul>
            <a href="listings/browse.php" class="btn btn-outline-primary btn-sm w-100 mt-3 fw-bold">Enter Marketplace Storefront</a>
        </div>
    </div>
</div>

<?php
require_once 'includes/footer.php';
?>