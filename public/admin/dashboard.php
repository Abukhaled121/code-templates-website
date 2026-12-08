<?php
require_once __DIR__ . '/../../src/includes/config.php';
require_once __DIR__ . '/../../src/includes/functions.php';
$pageTitle = 'Admin Dashboard - ' . SITE_NAME;
$navbarType = 'admin';
include __DIR__ . '/../../src/partials/header.php';

// Check if admin is logged in
if (!isLoggedIn('admin')) {
    redirect('../index.php');
}

// Get statistics
$db->query('SELECT COUNT(*) as count FROM developer');
$totalDevelopers = $db->single()['count'];

$db->query('SELECT COUNT(*) as count FROM code');
$totalCodes = $db->single()['count'];

$db->query('SELECT COUNT(*) as count FROM programming_language');
$totalLanguages = $db->single()['count'];

$db->query('SELECT COUNT(*) as count FROM category');
$totalCategories = $db->single()['count'];

// Get recent codes
$recentCodes = getCodes(null, null, null, 5);

// Get recent developers
$db->query('SELECT * FROM developer ORDER BY created_at DESC LIMIT 5');
$recentDevelopers = $db->resultset();
?>
    <main class="main-content">
        <div class="container">
            <?php
            $flashMessage = getFlashMessage();
            if ($flashMessage):
            ?>
            <div class="alert alert-<?php echo $flashMessage['type']; ?>">
                <?php echo escape($flashMessage['message']); ?>
            </div>
            <?php endif; ?>

            <!-- Welcome Section -->
            <div class="card mb-3">
                <div class="card-body">
                    <h1>Welcome, <?php echo getUserFullName('admin'); ?>!</h1>
                    <p>Manage your code templates system from this dashboard. You can oversee developers, programming languages, categories, and code templates.</p>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <span class="stat-number"><?php echo $totalDevelopers; ?></span>
                    <span class="stat-label">Total Developers</span>
                </div>
                <div class="stat-card">
                    <span class="stat-number"><?php echo $totalCodes; ?></span>
                    <span class="stat-label">Code Templates</span>
                </div>
                <div class="stat-card">
                    <span class="stat-number"><?php echo $totalLanguages; ?></span>
                    <span class="stat-label">Programming Languages</span>
                </div>
                <div class="stat-card">
                    <span class="stat-number"><?php echo $totalCategories; ?></span>
                    <span class="stat-label">Categories</span>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card mb-3">
                <div class="card-header">
                    <h2 class="card-title">Quick Actions</h2>
                </div>
                <div class="card-body">
                    <div class="grid grid-2">
                        <div>
                            <h4>Manage Content</h4>
                            <div class="quick-actions-grid">
                                <a href="manage-languages.php" class="btn btn-primary btn-sm">Add Language</a>
                                <a href="manage-categories.php" class="btn btn-primary btn-sm">Add Category</a>
                                <a href="manage-codes.php" class="btn btn-success btn-sm">Add Code Template</a>
                            </div>
                        </div>
                        <div>
                            <h4>User Management</h4>
                            <div class="quick-actions-grid">
                                <a href="manage-developers.php" class="btn btn-secondary btn-sm">View Developers</a>
                                <a href="manage-developers.php?action=add" class="btn btn-success btn-sm">Add Developer</a>
                                <a href="manage-admins.php" class="btn btn-warning btn-sm">Manage Admins</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-2">
                <!-- Recent Code Templates -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Recent Code Templates</h3>
                    </div>
                    <div class="card-body">
                        <?php if (empty($recentCodes)): ?>
                            <p>No code templates found.</p>
                        <?php else: ?>
                            <div class="recent-items-container">
                                <?php foreach ($recentCodes as $code): ?>
                                    <div class="recent-item">
                                        <h5 class="recent-item-title">
                                            <a href="view-code.php?id=<?php echo $code['id']; ?>">
                                                <?php echo escape($code['title']); ?>
                                            </a>
                                        </h5>
                                        <p class="recent-item-meta">
                                            <?php echo escape($code['language_name']); ?> • 
                                            <?php echo escape($code['category_name']); ?> • 
                                            <?php echo formatDate($code['date']); ?>
                                        </p>
                                        <p class="recent-item-description">
                                            <?php echo truncateText(escape($code['description']), 80); ?>
                                        </p>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <div class="mt-2">
                                <a href="manage-codes.php" class="btn btn-secondary btn-sm">View All Codes</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Recent Developers -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Recent Developers</h3>
                    </div>
                    <div class="card-body">
                        <?php if (empty($recentDevelopers)): ?>
                            <p>No developers found.</p>
                        <?php else: ?>
                            <div class="recent-items-container">
                                <?php foreach ($recentDevelopers as $developer): ?>
                                    <div class="recent-item">
                                        <h5 class="recent-item-title">
                                            <?php echo escape($developer['first_name'] . ' ' . $developer['last_name']); ?>
                                        </h5>
                                        <p class="recent-item-meta">
                                            <?php echo escape($developer['email']); ?>
                                        </p>
                                        <?php if ($developer['mobile']): ?>
                                            <p class="recent-item-meta">
                                                <?php echo escape($developer['mobile']); ?>
                                            </p>
                                        <?php endif; ?>
                                        <p class="recent-item-date">
                                            Joined: <?php echo formatDate($developer['created_at']); ?>
                                        </p>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <div class="mt-2">
                                <a href="manage-developers.php" class="btn btn-secondary btn-sm">View All Developers</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- System Information -->
            <div class="card mt-3">
                <div class="card-header">
                    <h3 class="card-title">System Information</h3>
                </div>
                <div class="card-body">
                    <div class="grid grid-3">
                        <div class="system-info-item">
                            <h5>Database Status</h5>
                            <p class="system-info-status">✓ Connected</p>
                            <p class="system-info-text">MySQL Database: <?php echo DB_NAME; ?></p>
                        </div>
                        <div class="system-info-item">
                            <h5>PHP Version</h5>
                            <p class="system-info-version"><?php echo phpversion(); ?></p>
                            <p class="system-info-text">Server: <?php echo $_SERVER['SERVER_SOFTWARE']; ?></p>
                        </div>
                        <div class="system-info-item">
                            <h5>Last Login</h5>
                            <p class="system-info-login"><?php echo date('M d, Y H:i'); ?></p>
                            <p class="system-info-text">Admin: <?php echo getUserFullName('admin'); ?> (<?php echo escape($_SESSION['admin_email']); ?>)</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
<?php include __DIR__ . '/../../src/partials/footer.php'; ?>

