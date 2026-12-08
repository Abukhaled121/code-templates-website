<?php
require_once __DIR__ . '/../../src/includes/config.php';
require_once __DIR__ . '/../../src/includes/functions.php';

// Check if developer is logged in
if (!isLoggedIn('developer')) {
    redirect('../index.php');
}

// Get code ID
$code_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$code_id) {
    setFlashMessage('danger', 'Invalid code template ID');
    redirect('dashboard.php');
}

// Get code details
$code = getCodeById($code_id);

if (!$code) {
    setFlashMessage('danger', 'Code template not found');
    redirect('dashboard.php');
}

$pageTitle = (isset($code['title']) ? escape($code['title']) . ' - ' : '') . SITE_NAME;
$navbarType = 'developer';
include __DIR__ . '/../../src/partials/header.php';
?>

    <main class="main-content">
        <div class="container">
            <!-- Breadcrumb -->
            <div class="breadcrumb-back">
                <a href="dashboard.php">← Back to Dashboard</a>
            </div>

            <!-- Code Template Details -->
            <div class="card">
                <div class="card-header">
                    <h1 class="card-title"><?php echo escape($code['title']); ?></h1>
                </div>
                <div class="card-body">
                    <!-- Meta Information -->
                    <div class="meta-info">
                        <div class="grid grid-2">
                            <div>
                                <p><strong>Programming Language:</strong> 
                                   <span class="meta-badge">
                                       <?php echo escape($code['language_name']); ?>
                                   </span>
                                </p>
                                <p><strong>Category:</strong> 
                                   <span class="meta-badge category">
                                       <?php echo escape($code['category_name']); ?>
                                   </span>
                                </p>
                            </div>
                            <div>
                                <p><strong>Submitted by:</strong> <?php echo escape($code['developer_name'] ?? 'Admin'); ?></p>
                                <p><strong>Date:</strong> <?php echo formatDate($code['date']); ?></p>
                                <p><strong>Added:</strong> <?php echo formatDate($code['created_at']); ?></p>
                            </div>
                        </div>
                    </div>

                    <!-- Description -->
                    <?php if ($code['description']): ?>
                        <div class="description-section">
                            <h3>Description</h3>
                            <p class="description-text"><?php echo nl2br(escape($code['description'])); ?></p>
                        </div>
                    <?php endif; ?>

                    <!-- Code Display -->
                    <div class="code-section">
                        <div class="code-header">
                            <h3>Code</h3>
                            <button onclick="copyCode()" class="btn btn-secondary btn-sm" id="copy-btn">
                                Copy Code
                            </button>
                        </div>
                        <div class="code-display" id="code-content">
                            <?php echo escape($code['code']); ?>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="actions-section">
                        <div class="actions-flex">
                            <a href="dashboard.php" class="btn btn-secondary">← Back to Dashboard</a>
                            
                            <?php if ($code['developer_id'] == $_SESSION['developer_id']): ?>
                                <button onclick="deleteCode(<?php echo $code['id']; ?>)" class="btn btn-danger">Delete</button>
                            <?php endif; ?>
                            
                            <button onclick="shareCode()" class="btn btn-success">Share</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Related Codes -->
            <?php
            // Get related codes (same language or category)
        $db->query('SELECT c.*, pl.name as language_name, cat.name as category_name, 
                           CONCAT(d.first_name, " ", d.last_name) as developer_name 
                        FROM code c 
                        LEFT JOIN programming_language pl ON c.language_id = pl.id 
                        LEFT JOIN category cat ON c.category_id = cat.id 
                        LEFT JOIN developer d ON c.developer_id = d.id 
                        WHERE (c.language_id = :language_id OR c.category_id = :category_id) 
                        AND c.id != :current_id 
                        ORDER BY c.created_at DESC 
                        LIMIT 4');
            $db->bind(':language_id', $code['language_id']);
            $db->bind(':category_id', $code['category_id']);
            $db->bind(':current_id', $code['id']);
            $relatedCodes = $db->resultset();
            ?>

            <?php if (!empty($relatedCodes)): ?>
                <div class="card mt-3">
                    <div class="card-header">
                        <h3 class="card-title">Related Code Templates</h3>
                    </div>
                    <div class="card-body">
                        <div class="grid grid-2">
                            <?php foreach ($relatedCodes as $relatedCode): ?>
                                <div class="related-code-card">
                                    <h5 class="related-code-title">
                                        <a href="view-code.php?id=<?php echo $relatedCode['id']; ?>">
                                            <?php echo escape($relatedCode['title']); ?>
                                        </a>
                                    </h5>
                                    <p class="related-code-meta">
                                        <?php echo escape($relatedCode['language_name']); ?> • 
                                        <?php echo escape($relatedCode['category_name']); ?>
                                    </p>
                                    <p class="related-code-description">
                                        <?php echo truncateText(escape($relatedCode['description']), 80); ?>
                                    </p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <script src="/code-templates-website/public/js/js/developer-view-code.js"></script>

<?php include __DIR__ . '/../../src/partials/footer.php'; ?>

