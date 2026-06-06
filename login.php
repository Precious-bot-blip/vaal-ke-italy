<?php
// 1. Include the database connection bridge
require_once 'config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect the user immediately if they are already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$error_msg = "";

// 2. Process the login form when submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error_msg = "Please fill in both your email address and password.";
    } else {
        try {
            // INNER JOIN to fetch the user's role name directly along with their details
            $sql = "SELECT u.*, r.role_name 
                    FROM users u 
                    INNER JOIN roles r ON u.role_id = r.role_id 
                    WHERE u.email = :email";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute(['email' => $email]);
            $user = $stmt->fetch();

            // 3. Verify the password 
            if ($user && password_verify($password, $user['password_hash'])) {
                
                session_regenerate_id(true);

                // 4. Save critical security identity flags into the session array
                $_SESSION['user_id']   = $user['user_id'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['user_role'] = $user['role_name']; 

                header("Location: index.php");
                exit();
            } else {
                $error_msg = "Invalid email address or password combination.";
            }
        } catch (PDOException $e) {
            $error_msg = "A system error occurred. Please try again later.";
        }
    }
}

require_once 'includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card shadow border-0 mt-4">
            <div class="card-body p-4 p-sm-5">
                <h3 class="card-title text-center mb-4 fw-bold text-primary">Welcome Back</h3>
                <p class="text-muted text-center small mb-4">Log into your profile to manage your trade interactions or listings.</p>

                <?php if (!empty($error_msg)): ?>
                    <div class="alert alert-danger" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i><?php echo $error_msg; ?>
                    </div>
                <?php endif; ?>

                <form action="login.php" method="POST">
                    <div class="mb-3">
                        <label for="email" class="form-label font-monospace small fw-bold text-uppercase">Email Address</label>
                        <input type="email" class="form-control" id="email" name="email" required placeholder="name@example.com">
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label font-monospace small fw-bold text-uppercase">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required placeholder="Enter your password">
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold shadow-sm">Sign In</button>
                </form>

                <div class="text-center mt-4">
                    <p class="mb-0 text-muted small">New to the platform? <a href="signup.php" class="fw-bold text-decoration-none">Create an account here</a></p>
                </div>

            </div>
        </div>
    </div>
</div>

<?php 
require_once 'includes/footer.php'; 
?>