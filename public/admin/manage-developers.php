<?php
require_once __DIR__ . '/../../src/includes/config.php';
require_once __DIR__ . '/../../src/includes/functions.php';
$pageTitle = 'Manage Developers - ' . SITE_NAME;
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
        $mobile = sanitize($_POST['mobile']);
        $errors = [];
        if (empty($first_name)) $errors[] = 'First name is required.';
        if (empty($last_name)) $errors[] = 'Last name is required.';
        if (empty($email) || !validateEmail($email)) $errors[] = 'Valid email is required.';
        if (empty($password) || strlen($password) < 6) $errors[] = 'Password must be at least 6 characters.';
        // Check for unique email
        $db->query('SELECT id FROM developer WHERE email = :email');
        $db->bind(':email', $email);
        if ($db->single()) $errors[] = 'Email already exists.';
        if (empty($errors)) {
            $db->query('INSERT INTO developer (first_name, last_name, email, password, mobile) VALUES (:first_name, :last_name, :email, :password, :mobile)');
            $db->bind(':first_name', $first_name);
            $db->bind(':last_name', $last_name);
            $db->bind(':email', $email);
            $db->bind(':password', $password); // Store password as plain text for demo
            $db->bind(':mobile', $mobile);
            if ($db->execute()) {
                setFlashMessage('success', 'Developer added successfully!');
            } else {
                setFlashMessage('danger', 'Failed to add developer.');
            }
        } else {
            setFlashMessage('danger', implode('<br>', $errors));
        }
    } elseif ($_POST['action'] === 'edit') {
        $id = (int)$_POST['id'];
        $first_name = sanitize($_POST['first_name']);
        $last_name = sanitize($_POST['last_name']);
        $email = sanitize($_POST['email']);
        $mobile = sanitize($_POST['mobile']);
        $errors = [];
        if (empty($first_name)) $errors[] = 'First name is required.';
        if (empty($last_name)) $errors[] = 'Last name is required.';
        if (empty($email) || !validateEmail($email)) $errors[] = 'Valid email is required.';
        // Check for unique email (exclude current developer)
        $db->query('SELECT id FROM developer WHERE email = :email AND id != :id');
        $db->bind(':email', $email);
        $db->bind(':id', $id);
        if ($db->single()) $errors[] = 'Email already exists.';
        if (empty($errors)) {
            $db->query('UPDATE developer SET first_name = :first_name, last_name = :last_name, email = :email, mobile = :mobile WHERE id = :id');
            $db->bind(':first_name', $first_name);
            $db->bind(':last_name', $last_name);
            $db->bind(':email', $email);
            $db->bind(':mobile', $mobile);
            $db->bind(':id', $id);
            if ($db->execute()) {
                setFlashMessage('success', 'Developer updated successfully!');
            } else {
                setFlashMessage('danger', 'Failed to update developer.');
            }
        } else {
            setFlashMessage('danger', implode('<br>', $errors));
        }
    } elseif ($_POST['action'] === 'delete') {
        $id = (int)$_POST['id'];
        if ($id) {
            $db->query('DELETE FROM developer WHERE id = :id');
            $db->bind(':id', $id);
            if ($db->execute()) {
                setFlashMessage('success', 'Developer deleted successfully!');
            } else {
                setFlashMessage('danger', 'Failed to delete developer.');
            }
        }
    }
}

// Get all developers
$db->query('SELECT * FROM developer ORDER BY created_at DESC');
$developers = $db->resultset();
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
            <!-- Add Developer -->
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Add Developer</h2>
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
                            <label for="mobile" class="form-label">Mobile Number (Optional):</label>
                            <input type="tel" name="mobile" id="mobile" class="form-control" placeholder="Enter mobile number">
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">Add Developer</button>
                        </div>
                    </form>
                </div>
            </div>
            <!-- Developers List -->
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Developers (<?php echo count($developers); ?>)</h2>
                </div>
                <div class="card-body">
                    <?php if (empty($developers)): ?>
                        <p>No developers found.</p>
                    <?php else: ?>
                        <div class="developers-list-container">
                            <?php foreach ($developers as $dev): ?>
                                <div class="developer-item-card">
                                    <div class="developer-item-content">
                                        <h4 class="developer-item-title"> <?php echo escape($dev['first_name'] . ' ' . $dev['last_name']); ?> </h4>
                                        <p class="developer-item-email"><strong>Email:</strong> <?php echo escape($dev['email']); ?></p>
                                        <?php if ($dev['mobile']): ?>
                                            <p class="developer-item-mobile"><strong>Mobile:</strong> <?php echo escape($dev['mobile']); ?></p>
                                        <?php endif; ?>
                                        <p class="developer-item-date">
                                            Registered: <?php echo formatDate($dev['created_at']); ?>
                                        </p>
                                    </div>
                                    <div class="developer-item-actions">
                                        <button onclick="editDeveloper(<?php echo $dev['id']; ?>, '<?php echo addslashes($dev['first_name']); ?>', '<?php echo addslashes($dev['last_name']); ?>', '<?php echo addslashes($dev['email']); ?>', '<?php echo addslashes($dev['mobile']); ?>')" class="btn btn-primary btn-sm">Edit</button>
                                        <form method="POST" onsubmit="return confirm('Are you sure you want to delete this developer?');">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?php echo $dev['id']; ?>">
                                            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                        </form>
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
            <h3>Edit Developer</h3>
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
                    <label for="editMobile" class="form-label">Mobile Number (Optional):</label>
                    <input type="tel" name="mobile" id="editMobile" class="form-control">
                </div>
                <div class="form-group">
                    <button type="submit" class="btn btn-primary">Update Developer</button>
                    <button type="button" class="btn btn-secondary" onclick="closeModal()">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</main>
<script src="/code-templates-website/public/js/js/admin-developers.js"></script>
<?php include __DIR__ . '/../../src/partials/footer.php'; ?>