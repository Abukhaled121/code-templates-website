<?php
require_once __DIR__ . '/../../src/includes/config.php';
require_once __DIR__ . '/../../src/includes/functions.php';
$pageTitle = 'Developer Dashboard - ' . SITE_NAME;
$navbarType = 'developer';
include __DIR__ . '/../../src/partials/header.php';

// Check if developer is logged in
if (!isLoggedIn('developer')) {
    redirect('../index.php');
}

// Get search parameters
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$language_filter = isset($_GET['language']) ? (int)$_GET['language'] : null;
$category_filter = isset($_GET['category']) ? (int)$_GET['category'] : null;

// Get codes with filters
$codes = getCodes($language_filter, $category_filter, $search, 20);

// Get filter options
$languages = getProgrammingLanguages();
$categories = getCategories();

// Get developer's submitted codes count
$db->query('SELECT COUNT(*) as count FROM code WHERE developer_id = :developer_id');
$db->bind(':developer_id', $_SESSION['developer_id']);
$myCodesCount = $db->single()['count'];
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
            <div class="card mb-3 welcome-section">
                <div class="card-body">
                    <h1>Welcome, <?php echo escape(getUserFullName('developer')); ?>!</h1>
                    <p>Browse code templates, search by language or category, and contribute your own code snippets to help the developer community.</p>
                    <div class="welcome-actions">
                        <a href="add-code.php" class="btn btn-primary">Add New Code Template</a>
                        <a href="my-codes.php" class="btn btn-secondary">View My Submissions</a>
                    </div>
                </div>
            </div>

            <!-- Search and Filter Section -->
            <div class="card mb-3">
                <div class="card-header">
                    <h2 class="card-title">Search & Filter Code Templates</h2>
                </div>
                <div class="card-body">
                    <form method="GET" class="search-filter">
                        <input type="text" name="search" id="search-input" class="form-control" 
                               placeholder="Search by title, description, or code content..." 
                               value="<?php echo escape($search); ?>">
                        
                        <select name="language" id="language-filter" class="form-control">
                            <option value="">All Languages</option>
                            <?php foreach ($languages as $language): ?>
                                <option value="<?php echo $language['id']; ?>" 
                                        <?php echo $language_filter == $language['id'] ? 'selected' : ''; ?>>
                                    <?php echo escape($language['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        
                        <select name="category" id="category-filter" class="form-control">
                            <option value="">All Categories</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?php echo $category['id']; ?>" 
                                        <?php echo $category_filter == $category['id'] ? 'selected' : ''; ?>>
                                    <?php echo escape($category['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        
                        <button type="submit" class="btn btn-primary">Search</button>
                        
                        <?php if ($search || $language_filter || $category_filter): ?>
                            <a href="dashboard.php" class="btn btn-secondary">Clear Filters</a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>

            <!-- Results Summary -->
            <?php if ($search || $language_filter || $category_filter): ?>
                <div class="alert alert-info">
                    <strong>Search Results:</strong> Found <?php echo count($codes); ?> code template(s)
                    <?php if ($search): ?>
                        for "<?php echo escape($search); ?>"
                    <?php endif; ?>
                    <?php if ($language_filter): ?>
                        in <?php echo escape($languages[array_search($language_filter, array_column($languages, 'id'))]['name'] ?? 'Unknown Language'); ?>
                    <?php endif; ?>
                    <?php if ($category_filter): ?>
                        under <?php echo escape($categories[array_search($category_filter, array_column($categories, 'id'))]['name'] ?? 'Unknown Category'); ?>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <!-- Code Templates Grid -->
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">
                        <?php if ($search || $language_filter || $category_filter): ?>
                            Search Results
                        <?php else: ?>
                            Latest Code Templates
                        <?php endif; ?>
                    </h2>
                </div>
                <div class="card-body">
                    <?php if (empty($codes)): ?>
                        <div class="empty-state">
                            <h3>No Code Templates Found</h3>
                            <?php if ($search || $language_filter || $category_filter): ?>
                                <p>Try adjusting your search criteria or <a href="dashboard.php">browse all templates</a>.</p>
                            <?php else: ?>
                                <p>Be the first to <a href="add-code.php">add a code template</a>!</p>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <div class="code-templates-grid">
                            <?php foreach ($codes as $code): ?>
                                <div class="card code-template-card">
                                    <div class="card-body">
                                        <h4 class="code-template-title">
                                            <a href="view-code.php?id=<?php echo $code['id']; ?>">
                                                <?php echo escape($code['title']); ?>
                                            </a>
                                        </h4>
                                        
                                        <div class="code-template-badges">
                                            <span class="code-template-badge">
                                                <?php echo escape($code['language_name']); ?>
                                            </span>
                                            <span class="code-template-badge category">
                                                <?php echo escape($code['category_name']); ?>
                                            </span>
                                        </div>
                                        
                                        <p class="code-template-description">
                                            <?php echo truncateText(escape($code['description']), 120); ?>
                                        </p>
                                        
                                        <div class="code-template-preview">
                                            <?php echo truncateText(escape($code['code']), 200); ?>
                                        </div>
                                        
                                        <div class="code-template-meta">
                                            <span class="code-template-author">
                                                By: <?php echo escape($code['developer_name'] ?? 'Admin'); ?> • 
                                                <span class="code-template-date"><?php echo formatDate($code['date']); ?></span>
                                            </span>
                                            <a href="view-code.php?id=<?php echo $code['id']; ?>" class="btn btn-primary btn-sm">
                                                View Details
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <?php if (count($codes) >= 20): ?>
                            <div class="results-limit-notice">
                                <p>Showing first 20 results. Use search filters to narrow down results.</p>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>
<?php include __DIR__ . '/../../src/partials/footer.php'; ?>

