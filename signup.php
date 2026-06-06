<?php
// 1. Include the secure database connection bridge
require_once 'config/db.php';

$success_msg = "";
$error_msg = "";

// 2. Process the registration form when submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name    = trim($_POST['full_name']);
    $email        = trim($_POST['email']);
    $phone_number = trim($_POST['phone_number']);
    $password     = $_POST['password'];
    $role_id      = intval($_POST['role_id']);

// 3. Validate the input data
    if (empty($full_name) || empty($email) || empty($phone_number) || empty($password) || empty($role_id)) {
        $error_msg = "All fields are required. Please fill out the form completely.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_msg = "Please enter a valid email address.";
    } else {
        try {
            // Check if the email is already registered in our system
            $check_stmt = $pdo->prepare("SELECT user_id FROM users WHERE email = :email");
            $check_stmt->execute(['email' => $email]);
            
            if ($check_stmt->fetch()) {
                $error_msg = "An account with this email address already exists.";
            } else {

                $password_hash = password_hash($password, PASSWORD_DEFAULT);

                // Insert the new user into the database
                $insert_sql = "INSERT INTO users (role_id, full_name, email, password_hash, phone_number) 
                               VALUES (:role_id, :full_name, :email, :password_hash, :phone_number)";
                
                $insert_stmt = $pdo->prepare($insert_sql);
                $insert_stmt->execute([
                    'role_id'       => $role_id,
                    'full_name'    => $full_name,
                    'email'        => $email,
                    'password_hash'=> $password_hash,
                    'phone_number' => $phone_number
                ]);

                $success_msg = "Account created successfully! You can now log in.";
            }
        } catch (PDOException $e) {
            $error_msg = "An error occurred while creating your account. Please try again.";
        }
    }
}

require_once 'includes/header.php';
?>

<!-- 4. The Visual Registration Interface (Bootstrap 5) -->
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card shadow border-0 mt-3">
            <div class="card-body p-4 p-sm-5">
                <h3 class="card-title text-center mb-4 fw-bold text-primary">Join Vaal Ke Italy</h3>
                <p class="text-muted text-center small mb-4">Connect and trade directly with local traders inside the Vaal community.</p>

                <!-- Dynamic Status Messages -->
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

                <!-- Registration Form -->
                <form action="signup.php" method="POST">
                    
                    <div class="mb-3">
                        <label for="full_name" class="form-label font-monospace small fw-bold text-uppercase">Full Name / Trading Name</label>
                        <input type="text" class="form-control text-capitalize" id="full_name" name="full_name" required placeholder="e.g. Sipho Khumalo">
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label font-monospace small fw-bold text-uppercase">Email Address</label>
                        <input type="email" class="form-control" id="email" name="email" required placeholder="name@example.com">
                    </div>

                    <div class="mb-3">
                        <label for="phone_number" class="form-label font-monospace small fw-bold text-uppercase">WhatsApp / Phone Number</label>
                        <input type="tel" class="form-control" id="phone_number" name="phone_number" required placeholder="e.g. 0712345678">
                    </div>

                    <!-- FOR RBAC: Selecting user privileges -->
                    <div class="mb-3">
                        <label for="role_id" class="form-label font-monospace small fw-bold text-uppercase">Account Type</label>
                        <select class="form-select border-primary" id="role_id" name="role_id" required>
                            <option value="" disabled selected>Choose how you will use the platform...</option>
                            <option value="3">I want to buy items (Buyer)</option>
                            <option value="2">I want to sell items (Informal Seller)</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label font-monospace small fw-bold text-uppercase">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required placeholder="Create a secure password">
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold shadow-sm">Create Account</button>
                </form>

                <div class="text-center mt-4">
                    <p class="mb-0 text-muted small">Already have an account? <a href="login.php" class="fw-bold text-decoration-none">Log In here</a></p>
                </div>

            </div>
        </div>
    </div>
</div>

<?php 
require_once 'includes/footer.php'; 
?>