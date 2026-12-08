<?php
require_once __DIR__ . '/../src/includes/config.php';
require_once __DIR__ . '/../src/includes/functions.php';

// Handle registration form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $first_name = sanitize($_POST['first_name']);
    $last_name = sanitize($_POST['last_name']);
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $mobile = isset($_POST['mobile']) ? sanitize($_POST['mobile']) : '';
    $errors = [];
    if (empty($first_name)) {
        $errors[] = 'First name is required.';
    }
    if (empty($last_name)) {
        $errors[] = 'Last name is required.';
    }
    if (empty($email)) {
        $errors[] = 'Email is required.';
    } elseif (!validateEmail($email)) {
        $errors[] = 'Please enter a valid email address.';
    }
    if (empty($password)) {
        $errors[] = 'Password is required.';
    } elseif (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters long.';
    }
    if ($password !== $confirm_password) {
        $errors[] = 'Passwords do not match.';
    }

    if (empty($errors)) {
        global $db;
        // Check if email exists in developer table
        $db->query('SELECT id FROM developer WHERE email = :email');
        $db->bind(':email', $email);
        $devExists = $db->single();
        if ($devExists) {
            $errors[] = 'Email already exists. Please use a different email.';
        } else {
            // Register as developer only
            $db->query('INSERT INTO developer (first_name, last_name, email, password, mobile) VALUES (:first_name, :last_name, :email, :password, :mobile)');
            $db->bind(':first_name', $first_name);
            $db->bind(':last_name', $last_name);
            $db->bind(':email', $email);
            $db->bind(':password', $password); // Store password as plain text for demo
            $db->bind(':mobile', $mobile);
            if ($db->execute()) {
                setFlashMessage('success', 'Developer registration successful! You can now login.');
                redirect('login.php');
            } else {
                $errors[] = 'Registration failed. Please try again.';
            }
        }
    }
    if (!empty($errors)) {
        setFlashMessage('danger', implode('<br>', $errors));
    }
}

$pageTitle = 'Developer Registration - ' . SITE_NAME;
$navbarType = 'public';
include __DIR__ . '/../src/partials/header.php';
?>
<main class="main-content">
    <section class="register-section">
        <div class="container">
            <div class="card auth-form">
                <div class="card-header">
                    <h2 class="card-title">Create Developer Account</h2>
                </div>
                <div class="card-body">
                    <?php $flashMessage = getFlashMessage(); if ($flashMessage): ?>
                        <div class="alert alert-<?php echo $flashMessage['type']; ?>">
                            <?php echo $flashMessage['message']; ?>
                        </div>
                    <?php endif; ?>
                    <form method="POST" id="registrationForm" autocomplete="off">
                        <div class="form-group">
                            <label for="first_name" class="form-label">First Name:</label>
                            <input type="text" name="first_name" id="first_name" class="form-control" required 
                                   value="<?php echo isset($_POST['first_name']) ? escape($_POST['first_name']) : ''; ?>" 
                                   placeholder="Enter your first name">
                        </div>
                        <div class="form-group">
                            <label for="last_name" class="form-label">Last Name:</label>
                            <input type="text" name="last_name" id="last_name" class="form-control" required 
                                   value="<?php echo isset($_POST['last_name']) ? escape($_POST['last_name']) : ''; ?>" 
                                   placeholder="Enter your last name">
                        </div>
                        <div class="form-group">
                            <label for="mobile" class="form-label">Mobile Number (Optional):</label>
                            <input type="tel" name="mobile" id="mobile" class="form-control" 
                                   value="<?php echo isset($_POST['mobile']) ? escape($_POST['mobile']) : ''; ?>" 
                                   placeholder="Enter your mobile number">
                        </div>
                        <div class="form-group">
                            <label for="email" class="form-label">Email Address:</label>
                            <input type="email" name="email" id="email" class="form-control" required 
                                   value="<?php echo isset($_POST['email']) ? escape($_POST['email']) : ''; ?>" 
                                   placeholder="Enter your email address">
                        </div>
                        <div class="form-group">
                            <label for="password" class="form-label">Password:</label>
                            <input type="password" name="password" id="password" class="form-control" required 
                                   placeholder="Enter a secure password (min 6 characters)">
                            <small class="password-hint">Password must be at least 6 characters long</small>
                        </div>
                        <div class="form-group">
                            <label for="confirm_password" class="form-label">Confirm Password:</label>
                            <input type="password" name="confirm_password" id="confirm_password" class="form-control" required 
                                   placeholder="Confirm your password">
                        </div>
                        <div class="form-group">
                            <label class="terms-checkbox">
                                <input type="checkbox" required>
                                <span>I agree to the terms and conditions and privacy policy</span>
                            </label>
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary w-100">Create Account</button>
                        </div>
                    </form>
                    <div class="text-center mt-3">
                        <p>Already have an account? <a href="login.php">Login here</a></p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include __DIR__ . '/../src/partials/footer.php'; ?> 