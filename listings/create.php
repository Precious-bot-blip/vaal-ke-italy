<?php
// 1. Hook into our centralized system bridge for database connectivity and session management
require_once '../config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. STRICT RBAC ACCESS CHECK
// Only logged-in users with the 'Seller' role are allowed to access this page and create product listings
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'Seller') {
    http_response_code(403); // Forbidden HTTP status
    die("Access Denied: Only registered Sellers can upload product listings to the platform.");
}

$success_msg = "";
$error_msg = "";

// 3. Process the product form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title']);
    $description = trim($_POST['description']);
    $price       = trim($_POST['price']);
    $quantity    = intval($_POST['stock_quantity']);
    $seller_id   = $_SESSION['user_id']; 

    // Basic Input Validations
    if (empty($title) || empty($description) || empty($price) || $quantity < 1) {
        $error_msg = "Please fill in all fields with valid information.";
    } elseif (!is_numeric($price) || floatval($price) <= 0) {
        $error_msg = "Please enter a valid positive price amount.";
    } else {
        try {
            // Prepared SQL Statement 
            $sql = "INSERT INTO products (seller_id, title, description, price, stock_quantity) 
                    VALUES (:seller_id, :title, :description, :price, :stock_quantity)";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                'seller_id'      => $seller_id,
                'title'          => $title,
                'description'    => $description,
                'price'          => $price,
                'stock_quantity' => $quantity
            ]);

            $success_msg = "Excellent! Your product has been listed on the marketplace successfully.";
        } catch (PDOException $e) {
            $error_msg = "Database processing error: Unable to save your listing. Please try again.";
        }
    }
}

// 4. Pull in the template frame header
require_once '../includes/header.php';
?>

<!-- 5. Visual Form Interface Layout (Bootstrap 5) -->
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../index.php" class="text-decoration-none">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">List an Item</li>
            </ol>
        </nav>

        <div class="card shadow border-0">
            <div class="card-body p-4 p-sm-5">
                <h3 class="card-title fw-bold text-primary mb-2"><i class="bi bi-tag-fill me-2"></i>Post a New Listing</h3>
                <p class="text-muted small mb-4">Provide detailed information about your product so buyers in the Vaal region can find it instantly.</p>

                <!-- Processing Feedback Alerts -->
                <?php if (!empty($error_msg)): ?>
                    <div class="alert alert-danger" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i><?php echo $error_msg; ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($success_msg)): ?>
                    <div class="alert alert-success" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i><?php echo $success_msg; ?>
                    </div>
                <?php endif; ?>

                <!-- Form Panel -->
                <form action="create.php" method="POST">
                    
                    <div class="mb-3">
                        <label for="title" class="form-label font-monospace small fw-bold text-uppercase">Product Title / Name</label>
                        <input type="text" class="form-control" id="title" name="title" required placeholder="e.g. Handmade Leather Sandals">
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label font-monospace small fw-bold text-uppercase">Full Description</label>
                        <textarea class="form-control" id="description" name="description" rows="4" required placeholder="Describe the item condition, sizes available, pickup points, etc."></textarea>
                    </div>

                    <div class="row">
                        <div class="col-sm-6 mb-3">
                            <label for="price" class="form-label font-monospace small fw-bold text-uppercase">Price (ZAR)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light fw-bold text-muted">R</span>
                                <input type="number" step="0.01" class="form-control" id="price" name="price" required placeholder="0.00">
                            </div>
                        </div>

                        <div class="col-sm-6 mb-3">
                            <label for="stock_quantity" class="form-label font-monospace small fw-bold text-uppercase">Available Stock</label>
                            <input type="number" class="form-control" id="stock_quantity" name="stock_quantity" value="1" min="1" required>
                        </div>
                    </div>

                    <div class="alert alert-light border small text-muted my-3">
                        <i class="bi bi-info-circle me-1 text-primary"></i> 
                        <strong>Low-Data Mode Notice:</strong> Images are set to a standard system placeholder to optimize page load speeds for mobile web consumers using mobile cellular data networks.
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold mt-2 shadow-sm">Publish to Marketplace</button>
                </form>

            </div>
        </div>
    </div>
</div>

<?php 
require_once '../includes/footer.php'; 
?>