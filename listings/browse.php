<?php
// 1. Hook into our centralized system bridge
require_once '../config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$products = [];
$error_msg = "";

try {
    // 2. Fetch all products along with the active seller details
    $sql = "SELECT p.*, u.full_name, u.phone_number, u.is_verified 
            FROM products p
            INNER JOIN users u ON p.seller_id = u.user_id
            ORDER BY p.created_at DESC";
    
    $stmt = $pdo->query($sql);
    $products = $stmt->fetchAll();
} catch (PDOException $e) {
    $error_msg = "Could not pull the active marketplace catalog. Please try again later.";
}

// 3. Render the structural header
require_once '../includes/header.php';
?>

<div class="container">
    <!-- Header Summary Block -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
        <div>
            <h2 class="fw-bold text-dark mb-1">Active Community Marketplace</h2>
            <p class="text-muted small mb-0">Discovering products posted directly by independent vendors across the Vaal region.</p>
        </div>
        <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'Seller'): ?>
            <a href="create.php" class="btn btn-primary btn-sm my-2 fw-bold shadow-sm">
                <i class="bi bi-plus-circle me-1"></i>List Your Goods
            </a>
        <?php endif; ?>
    </div>

    <!-- Error Fallback Alerts -->
    <?php if (!empty($error_msg)): ?>
        <div class="alert alert-danger" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i><?php echo $error_msg; ?>
        </div>
    <?php endif; ?>

    <!-- 4. Dynamic Marketplace Catalog Grid -->
    <?php if (empty($products)): ?>
        <div class="text-center my-5 py-4 bg-white rounded border border-light shadow-sm">
            <i class="bi bi-basket text-muted display-4"></i>
            <h4 class="mt-3 fw-bold text-muted">No items active right now</h4>
            <p class="text-muted small">Check back later or register as an informal trader to post your own inventory catalog!</p>
        </div>
    <?php else: ?>
        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
            <?php foreach ($products as $item): ?>
                <div class="col">
                    <div class="card h-100 border-0 shadow-sm rounded-3 overflow-hidden">
                        
                        <!-- Clean Textual Top Placeholder -->
                        <div class="bg-secondary-subtle d-flex align-items-center justify-content-center text-muted border-bottom" style="height: 160px;">
                            <i class="bi bi-image fs-1 opacity-50"></i>
                        </div>

                        <!-- Card Content Block -->
                        <div class="card-body p-3 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="card-title fw-bold text-dark text-truncate mb-0" title="<?php echo htmlspecialchars($item['title']); ?>">
                                    <?php echo htmlspecialchars($item['title']); ?>
                                </h5 static_alignment:>
                                <span class="badge bg-primary-subtle text-primary fw-bold ms-1">
                                    R<?php echo number_format($item['price'], 2); ?>
                                </span>
                            </div>

                            <p class="card-text text-muted small text-clamp-3 mb-3 flex-grow-1" style="display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                                <?php echo htmlspecialchars($item['description']); ?>
                            </p>

                            <!-- Seller Detail Meta Info Row -->
                            <div class="border-top pt-2 mt-auto">
                                <div class="d-flex align-items-center justify-content-between small">
                                    <div class="text-truncate me-2">
                                        <i class="bi bi-person text-muted me-1"></i>
                                        <span class="fw-semibold text-dark">
                                            <?php echo htmlspecialchars($item['full_name']); ?>
                                        </span>
                                        <?php if ($item['is_verified']): ?>
                                            <i class="bi bi-patch-check-fill text-success ms-1" title="Verified Local Trader"></i>
                                        <?php endif; ?>
                                    </div>
                                    <span class="text-muted font-monospace x-small">Qty: <?php echo $item['stock_quantity']; ?></span>
                                </div>
                            </div>
                        </div>

                        <div class="card-footer bg-white border-0 p-3 pt-0">
                            <!-- Direct Mobile Contact Action -->
                            <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $item['phone_number']); ?>?text=Hello%20I%20am%20interested%20in%20your%20listing:%20<?php echo urlencode($item['title']); ?>%20on%20Vaal%20Ke%20Italy" 
                               target="_blank" 
                               class="btn btn-success w-100 btn-sm fw-bold d-flex align-items-center justify-content-center gap-2 shadow-sm">
                                <i class="bi bi-whatsapp"></i> Contact Vendor
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php 
require_once '../includes/footer.php'; 
?>