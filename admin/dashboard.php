<?php
require_once '../config/db.php';

// 1. SESSION INITIALIZATION AND ACCESS CONTROL CHECKS
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. STRICT RBAC PRIVILEGE ENFORCEMENT
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'Admin') {
    http_response_code(403);
    die("Access Denied: You do not possess the required administrative credentials to access this secure zone.");
}

$success_msg = "";
$error_msg = "";

// 3. PROCESS ADMINISTRATIVE CRUD ACTIONS (Update Verification / Delete User)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    if (isset($_POST['action']) && $_POST['action'] === 'toggle_verify') {
        $target_user = intval($_POST['user_id']);
        $current_status = intval($_POST['current_status']);
        $new_status = ($current_status === 1) ? 0 : 1;

        try {
            $stmt = $pdo->prepare("UPDATE users SET is_verified = :new_status WHERE user_id = :user_id");
            $stmt->execute(['new_status' => $new_status, 'user_id' => $target_user]);
            $success_msg = "User verification state updated successfully.";
        } catch (PDOException $e) {
            $error_msg = "Failed to update target user verification parameters.";
        }
    }

    if (isset($_POST['action']) && $_POST['action'] === 'delete_user') {
        $target_user = intval($_POST['user_id']);

        try {
            // deleting a user automatically clears their product listings cleanly
            $stmt = $pdo->prepare("DELETE FROM users WHERE user_id = :user_id");
            $stmt->execute(['user_id' => $target_user]);
            $success_msg = "Account profile and associated marketplace assets successfully purged.";
        } catch (PDOException $e) {
            $error_msg = "System execution fault: Could not drop user account record.";
        }
    }
}

// 4. READ OPERATION (CRUD - Display Users)
// Pull list of users joined with their text description roles
$users_list = [];
try {
    $sql = "SELECT u.user_id, u.full_name, u.email, u.phone_number, u.is_verified, u.created_at, r.role_name 
            FROM users u
            INNER JOIN roles r ON u.role_id = r.role_id
            WHERE u.user_id != :admin_id 
            ORDER BY u.created_at DESC";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['admin_id' => $_SESSION['user_id']]);
    $users_list = $stmt->fetchAll();
} catch (PDOException $e) {
    $error_msg = "Could not pull system user logs from database.";
}

require_once '../includes/header.php';
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <h2 class="fw-bold text-dark"><i class="bi bi-speedometer2 me-2 text-primary"></i>System Oversight Dashboard</h2>
            <p class="text-muted small mb-4">Core Role-Based Access Control administrative command node. Manage registered users, review profiles, and manage system status indicators.</p>

            <?php if (!empty($error_msg)): ?>
                <div class="alert alert-danger" role="alert"><i class="bi bi-x-circle-fill me-2"></i><?php echo $error_msg; ?></div>
            <?php endif; ?>
            <?php if (!empty($success_msg)): ?>
                <div class="alert alert-success" role="alert"><i class="bi bi-check-circle-fill me-2"></i><?php echo $success_msg; ?></div>
            <?php endif; ?>

            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-white py-3 border-light">
                    <h5 class="mb-0 fw-bold text-muted small text-uppercase font-monospace">System Accounts Register</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 text-nowrap">
                            <thead class="table-light">
                                <tr class="font-monospace small">
                                    <th class="ps-3">User ID</th>
                                    <th>Full / Business Name</th>
                                    <th>Email Address</th>
                                    <th>Contact No</th>
                                    <th>System Access Role</th>
                                    <th>Status Verification</th>
                                    <th class="text-center pe-3">Administrative Actions</th>
                                </tr>
                            </thead>
                            <tbody class="small">
                                <?php if (empty($users_list)): ?>
                                    <tr>
                                        <td colspan="7" class="text-center py-4 text-muted">No external accounts registered in system logs yet.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($users_list as $row): ?>
                                        <tr>
                                            <td class="ps-3 font-monospace fw-bold text-muted">#<?php echo $row['user_id']; ?></td>
                                            <td><span class="fw-bold text-dark"><?php echo htmlspecialchars($row['full_name']); ?></span></td>
                                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                                            <td><?php echo htmlspecialchars($row['phone_number']); ?></td>
                                            <td>
                                                <span class="badge <?php echo ($row['role_name'] === 'Seller') ? 'bg-warning text-dark' : (($row['role_name'] === 'Admin') ? 'bg-danger' : 'bg-secondary'); ?>">
                                                    <?php echo $row['role_name']; ?>
                                                </span>
                                            </td>
                                            <td>
                                                <form action="dashboard.php" method="POST" class="d-inline">
                                                    <input type="hidden" name="user_id" value="<?php echo $row['user_id']; ?>">
                                                    <input type="hidden" name="current_status" value="<?php echo $row['is_verified']; ?>">
                                                    <input type="hidden" name="action" value="toggle_verify">
                                                    
                                                    <?php if ($row['is_verified']): ?>
                                                        <button type="submit" class="btn btn-sm btn-success py-0 px-2 fw-bold" style="font-size: 0.75rem;">
                                                            <i class="bi bi-patch-check-fill me-1"></i> Verified
                                                        </button>
                                                    <?php else: ?>
                                                        <button type="submit" class="btn btn-sm btn-outline-secondary py-0 px-2" style="font-size: 0.75rem;">
                                                            <i class="bi bi-x-circle me-1"></i> Unverified
                                                        </button>
                                                    <?php endif; ?>
                                                </form>
                                            </td>
                                            <td class="text-center pe-3">
                                                <form action="dashboard.php" method="POST" onsubmit="return confirm('CRITICAL WARNING: Are you completely certain you want to purge this entire user profile? This action is permanent and destroys their listings cascade records.');" class="d-inline">
                                                    <input type="hidden" name="user_id" value="<?php echo $row['user_id']; ?>">
                                                    <input type="hidden" name="action" value="delete_user">
                                                    <button type="submit" class="btn btn-outline-danger btn-sm py-1 px-2 border-0" title="Delete Profile Record">
                                                        <i class="bi bi-trash3-fill"></i> Purge User
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<?php 

<script>
document.addEventListener("DOMContentLoaded", function() {
    // Find all administrative forms on the page
    const deleteForms = document.querySelectorAll("form[onsubmit]");
    
    deleteForms.forEach(form => {
        form.addEventListener("submit", function(event) {
            console.log("Administrative delete request intercepted by JavaScript.");
        });
    });
});
</script>

require_once '../includes/footer.php'; 
?>