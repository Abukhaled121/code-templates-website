<?php
require_once __DIR__ . '/../../src/includes/config.php';
require_once __DIR__ . '/../../src/includes/functions.php';
$pageTitle = 'Manage Categories - ' . SITE_NAME;
$navbarType = 'admin';
include __DIR__ . '/../../src/partials/header.php';

// Check if admin is logged in
if (!isLoggedIn('admin')) {
    redirect('../index.php');
}

// Handle add, edit, and delete actions
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add') {
        $name = sanitize($_POST['name']);
        $errors = [];
        if (empty($name)) $errors[] = 'Category name is required.';
        // Check for unique name
        $db->query('SELECT id FROM category WHERE name = :name');
        $db->bind(':name', $name);
        if ($db->single()) $errors[] = 'Category already exists.';
        if (empty($errors)) {
            $db->query('INSERT INTO category (name) VALUES (:name)');
            $db->bind(':name', $name);
            if ($db->execute()) {
                setFlashMessage('success', 'Category added successfully!');
            } else {
                setFlashMessage('danger', 'Failed to add category.');
            }
        } else {
            setFlashMessage('danger', implode('<br>', $errors));
        }
    } elseif ($_POST['action'] === 'edit') {
        $id = (int)$_POST['id'];
        $name = sanitize($_POST['name']);
        $errors = [];
        if (empty($name)) $errors[] = 'Category name is required.';
        // Check for unique name (exclude current category)
        $db->query('SELECT id FROM category WHERE name = :name AND id != :id');
        $db->bind(':name', $name);
        $db->bind(':id', $id);
        if ($db->single()) $errors[] = 'Category already exists.';
        if (empty($errors)) {
            $db->query('UPDATE category SET name = :name WHERE id = :id');
            $db->bind(':name', $name);
            $db->bind(':id', $id);
            if ($db->execute()) {
                setFlashMessage('success', 'Category updated successfully!');
            } else {
                setFlashMessage('danger', 'Failed to update category.');
            }
        } else {
            setFlashMessage('danger', implode('<br>', $errors));
        }
    } elseif ($_POST['action'] === 'delete') {
        $id = (int)$_POST['id'];
        if ($id) {
            // Check if category is used in any code templates
            $db->query('SELECT COUNT(*) as count FROM code WHERE category_id = :id');
            $db->bind(':id', $id);
            $count = $db->single()['count'];
            if ($count > 0) {
                setFlashMessage('danger', 'Cannot delete this category. It is used in ' . $count . ' code template(s).');
            } else {
                $db->query('DELETE FROM category WHERE id = :id');
                $db->bind(':id', $id);
                if ($db->execute()) {
                    setFlashMessage('success', 'Category deleted successfully!');
                } else {
                    setFlashMessage('danger', 'Failed to delete category.');
                }
            }
        }
    }
}

// Get all categories
$db->query('SELECT * FROM category ORDER BY created_at DESC');
$categories = $db->resultset();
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
            <!-- Add Category -->
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Add Category</h2>
                </div>
                <div class="card-body">
                    <form method="POST" data-validate autocomplete="off">
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                        <div class="form-group">
                            <label for="name" class="form-label">Category Name:</label>
                            <input type="text" name="name" id="name" class="form-control" required placeholder="Enter category name">
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">Add Category</button>
                        </div>
                    </form>
                </div>
            </div>
            <!-- Categories List -->
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Categories (<?php echo count($categories); ?>)</h2>
                </div>
                <div class="card-body">
                    <?php if (empty($categories)): ?>
                        <p>No categories found.</p>
                    <?php else: ?>
                        <div class="categories-list-container">
                            <?php foreach ($categories as $cat): ?>
                                <div class="category-item-card">
                                    <div class="category-item-content">
                                        <h4 class="category-item-title"> <?php echo escape($cat['name']); ?> </h4>
                                        <p class="category-item-date">
                                            Created: <?php echo formatDate($cat['created_at']); ?>
                                        </p>
                                    </div>
                                    <div class="category-item-actions">
                                        <button onclick="editCategory(<?php echo $cat['id']; ?>, '<?php echo addslashes($cat['name']); ?>')" class="btn btn-primary btn-sm">Edit</button>
                                        <form method="POST" onsubmit="return confirm('Are you sure you want to delete this category?');">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?php echo $cat['id']; ?>">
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
            <h3>Edit Category</h3>
            <form method="POST" id="editForm">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" id="editId">
                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                <div class="form-group">
                    <label for="editName" class="form-label">Category Name:</label>
                    <input type="text" name="name" id="editName" class="form-control" required>
                </div>
                <div class="form-group">
                    <button type="submit" class="btn btn-primary">Update Category</button>
                    <button type="button" class="btn btn-secondary" onclick="closeModal()">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</main>
<script src="/code-templates-website/public/js/js/admin-categories.js"></script>
<?php include __DIR__ . '/../../src/partials/footer.php'; ?> 