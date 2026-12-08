<?php
require_once __DIR__ . '/../../src/includes/config.php';
require_once __DIR__ . '/../../src/includes/functions.php';
$pageTitle = 'Manage Codes - ' . SITE_NAME;
$navbarType = 'admin';
include __DIR__ . '/../../src/partials/header.php';

// Check if admin is logged in
if (!isLoggedIn('admin')) {
    redirect('../index.php');
}

// Handle add, edit, and delete actions
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add') {
        $title = sanitize($_POST['title']);
        $language_id = (int)$_POST['language_id'];
        $category_id = (int)$_POST['category_id'];
        $developer_id = !empty($_POST['developer_id']) ? (int)$_POST['developer_id'] : null;
        $description = sanitize($_POST['description']);
        $code = $_POST['code'];
        $date = sanitize($_POST['date']);
        $errors = [];
        if (empty($title)) $errors[] = 'Title is required.';
        if (!$language_id) $errors[] = 'Language is required.';
        if (!$category_id) $errors[] = 'Category is required.';
        if (empty($code)) $errors[] = 'Code is required.';
        if (empty($date)) $date = date('Y-m-d');
        if (empty($errors)) {
            $db->query('INSERT INTO code (category_id, language_id, title, description, code, date, developer_id) VALUES (:category_id, :language_id, :title, :description, :code, :date, :developer_id)');
            $db->bind(':category_id', $category_id);
            $db->bind(':language_id', $language_id);
            $db->bind(':title', $title);
            $db->bind(':description', $description);
            $db->bind(':code', $code);
            $db->bind(':date', $date);
            $db->bind(':developer_id', $developer_id, is_null($developer_id) ? PDO::PARAM_NULL : PDO::PARAM_INT);
            if ($db->execute()) {
                setFlashMessage('success', 'Code template added successfully!');
            } else {
                setFlashMessage('danger', 'Failed to add code template.');
            }
        } else {
            setFlashMessage('danger', implode('<br>', $errors));
        }
    } elseif ($_POST['action'] === 'edit') {
        $id = (int)$_POST['id'];
        $title = sanitize($_POST['title']);
        $language_id = (int)$_POST['language_id'];
        $category_id = (int)$_POST['category_id'];
        $developer_id = !empty($_POST['developer_id']) ? (int)$_POST['developer_id'] : null;
        $description = sanitize($_POST['description']);
        $code = $_POST['code'];
        $date = sanitize($_POST['date']);
        $errors = [];
        if (empty($title)) $errors[] = 'Title is required.';
        if (!$language_id) $errors[] = 'Language is required.';
        if (!$category_id) $errors[] = 'Category is required.';
        if (empty($code)) $errors[] = 'Code is required.';
        if (empty($date)) $date = date('Y-m-d');
        if (empty($errors)) {
            $db->query('UPDATE code SET category_id = :category_id, language_id = :language_id, title = :title, description = :description, code = :code, date = :date, developer_id = :developer_id WHERE id = :id');
            $db->bind(':category_id', $category_id);
            $db->bind(':language_id', $language_id);
            $db->bind(':title', $title);
            $db->bind(':description', $description);
            $db->bind(':code', $code);
            $db->bind(':date', $date);
            $db->bind(':developer_id', $developer_id, is_null($developer_id) ? PDO::PARAM_NULL : PDO::PARAM_INT);
            $db->bind(':id', $id);
            if ($db->execute()) {
                setFlashMessage('success', 'Code template updated successfully!');
            } else {
                setFlashMessage('danger', 'Failed to update code template.');
            }
        } else {
            setFlashMessage('danger', implode('<br>', $errors));
        }
    } elseif ($_POST['action'] === 'delete') {
        $id = (int)$_POST['id'];
        if ($id) {
            $db->query('DELETE FROM code WHERE id = :id');
            $db->bind(':id', $id);
            if ($db->execute()) {
                setFlashMessage('success', 'Code template deleted successfully!');
            } else {
                setFlashMessage('danger', 'Failed to delete code template.');
            }
        }
    }
}

// Get all codes, languages, categories, and developers
$db->query('SELECT c.*, pl.name as language_name, cat.name as category_name, 
                   CONCAT(d.first_name, " ", d.last_name) as developer_name 
            FROM code c 
            LEFT JOIN programming_language pl ON c.language_id = pl.id 
            LEFT JOIN category cat ON c.category_id = cat.id 
            LEFT JOIN developer d ON c.developer_id = d.id 
            ORDER BY c.created_at DESC');
$codes = $db->resultset();
$languages = getProgrammingLanguages();
$categories = getCategories();
$db->query('SELECT id, CONCAT(first_name, " ", last_name) as name FROM developer ORDER BY first_name, last_name');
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
        
        <div class="manage-codes-layout">
            <!-- Codes List Section -->
            <div class="codes-list-section">
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">Code Templates (<?php echo count($codes); ?>)</h2>
                    </div>
                    <div class="card-body">
                        <?php if (empty($codes)): ?>
                            <div class="empty-state">
                                <p>No code templates found.</p>
                            </div>
                        <?php else: ?>
                            <div class="codes-list-container">
                                <?php foreach ($codes as $code): ?>
                                    <div class="code-item-card">
                                        <div class="code-item-content">
                                            <h4 class="code-item-title"> <?php echo escape($code['title']); ?> </h4>
                                            <p class="code-item-meta"><strong>Language:</strong> <?php echo escape($code['language_name']); ?> | <strong>Category:</strong> <?php echo escape($code['category_name']); ?></p>
                                            <p class="code-item-developer"><strong>Developer:</strong> <?php echo $code['developer_name'] ? escape($code['developer_name']) : '<span class="na">N/A</span>'; ?></p>
                                            <p class="code-item-date">
                                                Date: <?php echo formatDate($code['date']); ?>
                                            </p>
                                            <?php if ($code['description']): ?>
                                                <p class="code-item-description">
                                                    <?php echo escape($code['description']); ?>
                                                </p>
                                            <?php endif; ?>
                                        </div>
                                        <div class="code-item-actions">
                                            <button onclick="editCodeFromData(<?php echo $code['id']; ?>)" 
                                                    data-title="<?php echo htmlspecialchars($code['title'], ENT_QUOTES); ?>"
                                                    data-language="<?php echo $code['language_id']; ?>"
                                                    data-category="<?php echo $code['category_id']; ?>"
                                                    data-developer="<?php echo $code['developer_id'] ? $code['developer_id'] : ''; ?>"
                                                    data-description="<?php echo htmlspecialchars($code['description'], ENT_QUOTES); ?>"
                                                    data-code="<?php echo htmlspecialchars($code['code'], ENT_QUOTES); ?>"
                                                    data-date="<?php echo $code['date']; ?>"
                                                    class="btn btn-primary btn-sm">Edit</button>
                                            <form method="POST" onsubmit="return confirm('Are you sure you want to delete this code template?');">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?php echo $code['id']; ?>">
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

            <!-- Add Code Form (40%) -->
            <div style="flex: 2;">
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">Add Code Template</h2>
                    </div>
                    <div class="card-body">
                        <form method="POST" data-validate autocomplete="off">
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                            <div class="form-group">
                                <label for="title" class="form-label">Title:</label>
                                <input type="text" name="title" id="title" class="form-control" required placeholder="Enter code title">
                            </div>
                            <div class="form-group">
                                <label for="language_id" class="form-label">Language:</label>
                                <select name="language_id" id="language_id" class="form-control" required>
                                    <option value="">Select language</option>
                                    <?php foreach ($languages as $lang): ?>
                                        <option value="<?php echo $lang['id']; ?>"><?php echo escape($lang['name']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="category_id" class="form-label">Category:</label>
                                <select name="category_id" id="category_id" class="form-control" required>
                                    <option value="">Select category</option>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?php echo $cat['id']; ?>"><?php echo escape($cat['name']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="developer_id" class="form-label">Developer:</label>
                                <select name="developer_id" id="developer_id" class="form-control">
                                    <option value="">Select developer (optional)</option>
                                    <?php foreach ($developers as $dev): ?>
                                        <option value="<?php echo $dev['id']; ?>"><?php echo escape($dev['name']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="description" class="form-label">Description:</label>
                                <textarea name="description" id="description" class="form-control textarea" placeholder="Brief description..."></textarea>
                            </div>
                            <div class="form-group">
                                <label for="code" class="form-label">Code:</label>
                                <textarea name="code" id="code" class="form-control code-input" required placeholder="Paste your code here..."></textarea>
                            </div>
                            <div class="form-group">
                                <label for="date" class="form-label">Date:</label>
                                <input type="date" name="date" id="date" class="form-control" value="<?php echo date('Y-m-d'); ?>">
                            </div>
                            <div class="form-group">
                                <button type="submit" class="btn btn-primary">Add Code</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Edit Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <span class="modal-close" onclick="closeModal()">&times;</span>
            <h3>Edit Code Template</h3>
            <form method="POST" id="editForm">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" id="editId">
                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                <div class="form-group">
                    <label for="editTitle" class="form-label">Title:</label>
                    <input type="text" name="title" id="editTitle" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="editLanguage" class="form-label">Language:</label>
                    <select name="language_id" id="editLanguage" class="form-control" required>
                        <option value="">Select language</option>
                        <?php foreach ($languages as $lang): ?>
                            <option value="<?php echo $lang['id']; ?>"><?php echo escape($lang['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="editCategory" class="form-label">Category:</label>
                    <select name="category_id" id="editCategory" class="form-control" required>
                        <option value="">Select category</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>"><?php echo escape($cat['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="editDeveloper" class="form-label">Developer:</label>
                    <select name="developer_id" id="editDeveloper" class="form-control">
                        <option value="">Select developer (optional)</option>
                        <?php foreach ($developers as $dev): ?>
                            <option value="<?php echo $dev['id']; ?>"><?php echo escape($dev['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="editDescription" class="form-label">Description:</label>
                    <textarea name="description" id="editDescription" class="form-control textarea"></textarea>
                </div>
                <div class="form-group">
                    <label for="editCode" class="form-label">Code:</label>
                    <textarea name="code" id="editCode" class="form-control code-input" required></textarea>
                </div>
                <div class="form-group">
                    <label for="editDate" class="form-label">Date:</label>
                    <input type="date" name="date" id="editDate" class="form-control">
                </div>
                <div class="form-group">
                    <button type="submit" class="btn btn-primary">Update Code</button>
                    <button type="button" class="btn btn-secondary" onclick="closeModal()">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</main>
<script src="/code-templates-website/public/js/js/admin-manage-codes.js"></script>
<?php include __DIR__ . '/../../src/partials/footer.php'; ?> 