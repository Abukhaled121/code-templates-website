<?php
require_once __DIR__ . '/../../src/includes/config.php';
require_once __DIR__ . '/../../src/includes/functions.php';
$pageTitle = 'Manage Admins - ' . SITE_NAME;
$navbarType = 'admin';
include __DIR__ . '/../../src/partials/header.php';

// Check if admin is logged in
if (!isLoggedIn('admin')) {
    redirect('../index.php');
}

// Handle add, edit, and delete actions
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add') {
        $first_name = sanitize($_POST['first_name']);
        $last_name = sanitize($_POST['last_name']);
        $email = sanitize($_POST['email']);
        $password = $_POST['password'];
        $errors = [];
        if (empty($first_name)) $errors[] = 'First name is required.';
        if (empty($last_name)) $errors[] = 'Last name is required.';
        if (empty($email) || !validateEmail($email)) $errors[] = 'Valid email is required.';
        if (empty($password) || strlen($password) < 6) $errors[] = 'Password must be at least 6 characters.';
        // Check for unique email
        $db->query('SELECT id FROM admin WHERE email = :email');
        $db->bind(':email', $email);
        if ($db->single()) $errors[] = 'Email already exists.';
        if (empty($errors)) {
            $db->query('INSERT INTO admin (first_name, last_name, email, password) VALUES (:first_name, :last_name, :email, :password)');
            $db->bind(':first_name', $first_name);
            $db->bind(':last_name', $last_name);
            $db->bind(':email', $email);
            $db->bind(':password', $password); // Store password as plain text for demo
            if ($db->execute()) {
                setFlashMessage('success', 'Admin added successfully!');
            } else {
                setFlashMessage('danger', 'Failed to add admin.');
            }
        } else {
            setFlashMessage('danger', implode('<br>', $errors));
        }
    } elseif ($_POST['action'] === 'edit') {
        $id = (int)$_POST['id'];
        $first_name = sanitize($_POST['first_name']);
        $last_name = sanitize($_POST['last_name']);
        $email = sanitize($_POST['email']);
        $errors = [];
        if (empty($first_name)) $errors[] = 'First name is required.';
        if (empty($last_name)) $errors[] = 'Last name is required.';
        if (empty($email) || !validateEmail($email)) $errors[] = 'Valid email is required.';
        // Check for unique email (exclude current admin)
        $db->query('SELECT id FROM admin WHERE email = :email AND id != :id');
        $db->bind(':email', $email);
        $db->bind(':id', $id);
        if ($db->single()) $errors[] = 'Email already exists.';
        if (empty($errors)) {
            $db->query('UPDATE admin SET first_name = :first_name, last_name = :last_name, email = :email WHERE id = :id');
            $db->bind(':first_name', $first_name);
            $db->bind(':last_name', $last_name);
            $db->bind(':email', $email);
            $db->bind(':id', $id);
            if ($db->execute()) {
                setFlashMessage('success', 'Admin updated successfully!');
            } else {
                setFlashMessage('danger', 'Failed to update admin.');
            }
        } else {
            setFlashMessage('danger', implode('<br>', $errors));
        }
    } elseif ($_POST['action'] === 'delete') {
        $id = (int)$_POST['id'];
        // Prevent deleting the current admin
        if ($id == $_SESSION['admin_id']) {
            setFlashMessage('danger', 'You cannot delete your own account.');
        } elseif ($id) {
            $db->query('DELETE FROM admin WHERE id = :id');
            $db->bind(':id', $id);
            if ($db->execute()) {
                setFlashMessage('success', 'Admin deleted successfully!');
            } else {
                setFlashMessage('danger', 'Failed to delete admin.');
            }
        }
    }
}

// Get all admins
$db->query('SELECT * FROM admin ORDER BY created_at DESC');
$admins = $db->resultset();
?>
<main class="main-content">
    <div class="container">
        <?php $flashMessage = getFlashMessage(); if ($flashMessage): ?>
            <div class="alert alert-<?php echo $flashMessage['type']; ?>">
                <?php echo escape($flashMessage['message']); ?>
            </div>
        <?php endif; ?>
        <div class="breadcrumb-back">
            <a href="dashboard.php">← Back to Dashboard</a>
        </div>
        <div class="grid grid-2">
            <!-- Add Admin -->
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Add Admin</h2>
                </div>
                <div class="card-body">
                    <form method="POST" data-validate autocomplete="off">
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                        <div class="form-group">
                            <label for="first_name" class="form-label">First Name:</label>
                            <input type="text" name="first_name" id="first_name" class="form-control" required placeholder="Enter first name">
                        </div>
                        <div class="form-group">
                            <label for="last_name" class="form-label">Last Name:</label>
                            <input type="text" name="last_name" id="last_name" class="form-control" required placeholder="Enter last name">
                        </div>
                        <div class="form-group">
                            <label for="email" class="form-label">Email Address:</label>
                            <input type="email" name="email" id="email" class="form-control" required placeholder="Enter email address">
                        </div>
                        <div class="form-group">
                            <label for="password" class="form-label">Password:</label>
                            <input type="password" name="password" id="password" class="form-control" required placeholder="Enter password (min 6 characters)">
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">Add Admin</button>
                        </div>
                    </form>
                </div>
            </div>
            <!-- Admins List -->
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Admins (<?php echo count($admins); ?>)</h2>
                </div>
                <div class="card-body">
                    <?php if (empty($admins)): ?>
                        <p>No admins found.</p>
                    <?php else: ?>
                        <div class="admins-list-container">
                            <?php foreach ($admins as $admin): ?>
                                <div class="admin-item-card">
                                    <div class="admin-item-content">
                                        <h4 class="admin-item-title">
                                            <?php echo escape($admin['first_name'] . ' ' . $admin['last_name']); ?>
                                            <?php if ($admin['id'] == $_SESSION['admin_id']): ?>
                                                <span class="admin-item-current">Current</span>
                                            <?php endif; ?>
                                        </h4>
                                        <p class="admin-item-email"><strong>Email:</strong> <?php echo escape($admin['email']); ?></p>
                                        <p class="admin-item-date">
                                            Created: <?php echo formatDate($admin['created_at']); ?>
                                        </p>
                                    </div>
                                    <div class="admin-item-actions">
                                        <button onclick="editAdmin(<?php echo $admin['id']; ?>, '<?php echo addslashes($admin['first_name']); ?>', '<?php echo addslashes($admin['last_name']); ?>', '<?php echo addslashes($admin['email']); ?>')" class="btn btn-primary btn-sm">Edit</button>
                                        <?php if ($admin['id'] != $_SESSION['admin_id']): ?>
                                            <form method="POST" onsubmit="return confirm('Are you sure you want to delete this admin?');">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?php echo $admin['id']; ?>">
                                                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                            </form>
                                        <?php else: ?>
                                            <button class="btn btn-secondary btn-sm" disabled>Current Admin</button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <!-- Edit Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <span class="modal-close" onclick="closeModal()">&times;</span>
            <h3>Edit Admin</h3>
            <form method="POST" id="editForm">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" id="editId">
                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                <div class="form-group">
                    <label for="editFirstName" class="form-label">First Name:</label>
                    <input type="text" name="first_name" id="editFirstName" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="editLastName" class="form-label">Last Name:</label>
                    <input type="text" name="last_name" id="editLastName" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="editEmail" class="form-label">Email Address:</label>
                    <input type="email" name="email" id="editEmail" class="form-control" required>
                </div>
                <div class="form-group">
                    <button type="submit" class="btn btn-primary">Update Admin</button>
                    <button type="button" onclick="closeModal()" class="btn btn-secondary">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</main>

<script src="/code-templates-website/public/js/js/admin-manage-admins.js"></script>

<?php include __DIR__ . '/../../src/partials/footer.php'; ?> 