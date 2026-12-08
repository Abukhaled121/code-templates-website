<?php

require_once __DIR__ . '/../src/includes/config.php';
require_once __DIR__ . '/../src/includes/functions.php';

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    $user_type = $_POST['user_type'];
    $errors = [];

    if (empty($user_type) || !in_array($user_type, ['admin', 'developer'])) {
        $errors[] = 'Please select a user type.';
    }
    if (empty($email) || empty($password)) {
        $errors[] = 'Please fill in all fields.';
    } elseif (!validateEmail($email)) {
        $errors[] = 'Please enter a valid email address.';
    }

    if (empty($errors)) {
        if ($user_type == 'admin') {
            if (loginAdmin($email, $password)) {
                redirect('admin/dashboard.php');
            } else {
                $errors[] = 'Invalid admin credentials.';
            }
        } else {
            if (loginDeveloper($email, $password)) {
                redirect('developer/dashboard.php');
            } else {
                $errors[] = 'Invalid developer credentials.';
            }
        }
    }
    if (!empty($errors)) {
        setFlashMessage('danger', implode('<br>', $errors));
    }
}

// Redirect if already logged in
if (isLoggedIn('admin')) {
    redirect('admin/dashboard.php');
} elseif (isLoggedIn('developer')) {
    redirect('developer/dashboard.php');
}

$pageTitle = SITE_NAME . ' - Login';
$navbarType = 'public';
include __DIR__ . '/../src/partials/header.php';
?>
<main class="main-content">
    <section class="login-section">
        <div class="container">
            <div class="card auth-form">
                <div class="card-header">
                    <h2 class="card-title">Login</h2>
                </div>
                <div class="card-body">
                    <?php $flashMessage = getFlashMessage(); if ($flashMessage): ?>
                        <div class="alert alert-<?php echo $flashMessage['type']; ?>">
                            <?php echo escape($flashMessage['message']); ?>
                        </div>
                    <?php endif; ?>
                    <form method="POST" autocomplete="off">
                        <div class="form-group">
                            <label for="user_type" class="form-label">Login as:</label>
                            <select name="user_type" id="user_type" class="form-control" required>
                                <option value="">Select user type</option>
                                <option value="admin" <?php if(isset($_POST['user_type']) && $_POST['user_type']==='admin') echo 'selected'; ?>>Admin</option>
                                <option value="developer" <?php if(isset($_POST['user_type']) && $_POST['user_type']==='developer') echo 'selected'; ?>>Developer</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="email" class="form-label">Email Address:</label>
                            <input type="email" name="email" id="email" class="form-control" required value="<?php echo isset($_POST['email']) ? escape($_POST['email']) : ''; ?>" placeholder="Enter your email address">
                        </div>
                        <div class="form-group">
                            <label for="password" class="form-label">Password:</label>
                            <input type="password" name="password" id="password" class="form-control" required placeholder="Enter your password">
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary w-100">Login</button>
                        </div>
                    </form>
                    <div class="text-center mt-3">
                        <p>Don't have an account? <a href="register.php">Register here</a></p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
<?php include __DIR__ . '/../src/partials/footer.php'; ?> 