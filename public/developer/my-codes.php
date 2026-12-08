<?php
require_once __DIR__ . '/../../src/includes/config.php';
require_once __DIR__ . '/../../src/includes/functions.php';

// Check if developer is logged in
if (!isLoggedIn('developer')) {
    redirect('../index.php');
}

// Get developer's codes
$db->query('SELECT c.*, pl.name as language_name, cat.name as category_name 
            FROM code c 
            LEFT JOIN programming_language pl ON c.language_id = pl.id 
            LEFT JOIN category cat ON c.category_id = cat.id 
            WHERE c.developer_id = :developer_id 
            ORDER BY c.created_at DESC');
$db->bind(':developer_id', $_SESSION['developer_id']);
$myCodes = $db->resultset();

$pageTitle = 'My Codes - ' . SITE_NAME;
$navbarType = 'developer';
include __DIR__ . '/../../src/partials/header.php';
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

            <!-- Breadcrumb -->
            <div class="breadcrumb-back">
                <a href="dashboard.php">← Back to Dashboard</a>
            </div>

            <!-- Header Section -->
            <div class="card mb-3 header-section">
                <div class="card-body">
                    <div class="header-content">
                        <div class="header-info">
                            <h1>My Code Templates</h1>
                            <p>Manage your submitted code templates. You have submitted <?php echo count($myCodes); ?> template(s).</p>
                        </div>
                        <div class="header-actions">
                            <a href="add-code.php" class="btn btn-primary">Add New Template</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- My Codes List -->
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Your Submissions</h2>
                </div>
                <div class="card-body">
                    <?php if (empty($myCodes)): ?>
                        <div class="empty-state">
                            <h3>No Code Templates Yet</h3>
                            <p>You haven't submitted any code templates yet.</p>
                            <a href="add-code.php" class="btn btn-primary">Submit Your First Template</a>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Title</th>
                                        <th>Language</th>
                                        <th>Category</th>
                                        <th>Date</th>
                                        <th>Created</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($myCodes as $code): ?>
                                        <tr>
                                            <td>
                                                <div class="code-title"><?php echo escape($code['title']); ?></div>
                                                <?php if ($code['description']): ?>
                                                    <div class="code-description">
                                                        <?php echo truncateText(escape($code['description']), 60); ?>
                                                    </div>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <span class="code-badge">
                                                    <?php echo escape($code['language_name']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="code-badge category">
                                                    <?php echo escape($code['category_name']); ?>
                                                </span>
                                            </td>
                                            <td><?php echo formatDate($code['date']); ?></td>
                                            <td><?php echo formatDate($code['created_at']); ?></td>
                                            <td>
                                                <div class="code-actions">
                                                    <a href="view-code.php?id=<?php echo $code['id']; ?>" 
                                                       class="btn btn-primary btn-sm">View</a>
                                                    <a href="edit-code.php?id=<?php echo $code['id']; ?>" 
                                                       class="btn btn-secondary btn-sm">Edit</a>
                                                    <button onclick="deleteCode(<?php echo $code['id']; ?>, '<?php echo addslashes($code['title']); ?>')" 
                                                            class="btn btn-danger btn-sm">Delete</button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <!-- Statistics -->
                        <div class="statistics-section">
                            <div class="statistics-grid">
                                <div class="stat-item">
                                    <span class="stat-number total"><?php echo count($myCodes); ?></span>
                                    <span class="stat-label">Total Templates</span>
                                </div>
                                <div class="stat-item">
                                    <?php
                                    $languages = array_unique(array_column($myCodes, 'language_name'));
                                    ?>
                                    <span class="stat-number languages"><?php echo count($languages); ?></span>
                                    <span class="stat-label">Languages Used</span>
                                </div>
                                <div class="stat-item">
                                    <?php
                                    $categories = array_unique(array_column($myCodes, 'category_name'));
                                    ?>
                                    <span class="stat-number categories"><?php echo count($categories); ?></span>
                                    <span class="stat-label">Categories Covered</span>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>

    <script src="/code-templates-website/public/js/js/developer-my-codes.js"></script>

<?php include __DIR__ . '/../../src/partials/footer.php'; ?>

