<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if a user is logged in and what their role is
$is_logged_in = isset($_SESSION['user_id']);
$user_role = $_SESSION['user_role'] ?? ''; // Can be 'Admin', 'Seller', or 'Buyer'
$user_name = $_SESSION['full_name'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vaal Ke Italy | C2C Marketplace</title>
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        /* professional look */
        .navbar-brand {
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        .bg-vaal {
            background-color: #0d6efd; 
        }
    </style>
</head>
<body class="bg-light">

<!-- Navigation Bar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-vaal shadow-sm">
    <div class="container">
        <!-- Logo / Brand Link -->
        <a class="navbar-brand" href="/index.php">
            <i class="bi bi-shop me-2"></i>Vaal Ke Italy
        </a>
        
        <!-- Mobile Toggle Button -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navbar Links -->
        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="/index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/listings/browse.php">Browse Marketplace</a>
                </li>
                
                
                <?php if ($is_logged_in): ?>
                    <?php if ($user_role === 'Seller'): ?>
                        <!-- Links only visible to Sellers -->
                        <li class="nav-item">
                            <a class="nav-link text-warning" href="/listings/create.php"><i class="bi bi-plus-circle me-1"></i>Sell an Item</a>
                        </li>
                    <?php static_alignment: elseif ($user_role === 'Admin'): ?>
                        <!-- Links only visible to Administrators -->
                        <li class="nav-item">
                            <a class="nav-link text-info" href="/admin/dashboard.php"><i class="bi bi-speedometer2 me-1"></i>Admin Dashboard</a>
                        </li>
                    <?php endif; ?>
                <?php endif; ?>
            </ul>

            <div class="d-flex align-items-center">
                <?php if ($is_logged_in): ?>
                    <span class="navbar-text text-white me-3 d-none d-sm-inline">
                        Hello, <strong><?php echo htmlspecialchars($user_name); ?></strong> (<?php echo $user_role; ?>)
                    </span>
                    <a href="/logout.php" class="btn btn-outline-light btn-sm">Logout</a>
                <?php else: ?>
                    <a href="/login.php" class="btn btn-outline-light btn-sm me-2">Login</a>
                    <a href="/signup.php" class="btn btn-warning btn-sm fw-bold">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<div class="container my-4">