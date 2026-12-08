<?php
require_once __DIR__ . '/../../src/includes/config.php';
require_once __DIR__ . '/../../src/includes/functions.php';
$pageTitle = 'Manage Programming Languages - ' . SITE_NAME;
$navbarType = 'admin';
include __DIR__ . '/../../src/partials/header.php';

// Check if admin is logged in
if (!isLoggedIn('admin')) {
    redirect('../index.php');
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
                $name = sanitize($_POST['name']);
                $description = sanitize($_POST['description']);
                
                if (!empty($name)) {
                    $db->query('INSERT INTO programming_language (name, description) VALUES (:name, :description)');
                    $db->bind(':name', $name);
                    $db->bind(':description', $description);
                    
                    if ($db->execute()) {
                        setFlashMessage('success', 'Programming language added successfully!');
                    } else {
                        setFlashMessage('danger', 'Failed to add programming language. It may already exist.');
                    }
                } else {
                    setFlashMessage('danger', 'Language name is required.');
                }
                break;
                
            case 'edit':
                $id = (int)$_POST['id'];
                $name = sanitize($_POST['name']);
                $description = sanitize($_POST['description']);
                
                if (!empty($name) && $id) {
                    $db->query('UPDATE programming_language SET name = :name, description = :description WHERE id = :id');
                    $db->bind(':name', $name);
                    $db->bind(':description', $description);
                    $db->bind(':id', $id);
                    
                    if ($db->execute()) {
                        setFlashMessage('success', 'Programming language updated successfully!');
                    } else {
                        setFlashMessage('danger', 'Failed to update programming language.');
                    }
                }
                break;
                
            case 'delete':
                $id = (int)$_POST['id'];
                
                if ($id) {
                    // Check if language is used in any code templates
                    $db->query('SELECT COUNT(*) as count FROM code WHERE language_id = :id');
                    $db->bind(':id', $id);
                    $count = $db->single()['count'];
                    
                    if ($count > 0) {
                        setFlashMessage('danger', 'Cannot delete this language. It is used in ' . $count . ' code template(s).');
                    } else {
                        $db->query('DELETE FROM programming_language WHERE id = :id');
                        $db->bind(':id', $id);
                        
                        if ($db->execute()) {
                            setFlashMessage('success', 'Programming language deleted successfully!');
                        } else {
                            setFlashMessage('danger', 'Failed to delete programming language.');
                        }
                    }
                }
                break;
        }
    }
}

// Get all programming languages
$languages = getProgrammingLanguages();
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

            <div class="grid grid-2">
                <!-- Add New Language -->
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">Add Programming Language</h2>
                    </div>
                    <div class="card-body">
                        <form method="POST" data-validate>
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                            
                            <div class="form-group">
                                <label for="name" class="form-label">Language Name: *</label>
                                <input type="text" name="name" id="name" class="form-control" required 
                                       placeholder="e.g., Python, JavaScript, C++">
                            </div>

                            <div class="form-group">
                                <label for="description" class="form-label">Description:</label>
                                <textarea name="description" id="description" class="form-control textarea" 
                                          placeholder="Brief description of the programming language..."></textarea>
                            </div>

                            <div class="form-group">
                                <button type="submit" class="btn btn-primary">Add Language</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Languages List -->
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">Programming Languages (<?php echo count($languages); ?>)</h2>
                    </div>
                    <div class="card-body">
                        <?php if (empty($languages)): ?>
                            <p>No programming languages found.</p>
                        <?php else: ?>
                            <div class="languages-list-container">
                                <?php foreach ($languages as $language): ?>
                                    <div class="language-item-card">
                                        <div class="language-item-content">
                                            <div class="language-item-info">
                                                <h4 class="language-item-title"><?php echo escape($language['name']); ?></h4>
                                                <?php if ($language['description']): ?>
                                                    <p class="language-item-description">
                                                        <?php echo escape($language['description']); ?>
                                                    </p>
                                                <?php endif; ?>
                                                <p class="language-item-date">
                                                    Added: <?php echo formatDate($language['created_at']); ?>
                                                </p>
                                            </div>
                                            <div class="language-item-actions">
                                                <button onclick="editLanguage(<?php echo $language['id']; ?>, '<?php echo addslashes($language['name']); ?>', '<?php echo addslashes($language['description']); ?>')" 
                                                        class="btn btn-primary btn-sm">Edit</button>
                                                <button onclick="deleteLanguage(<?php echo $language['id']; ?>, '<?php echo addslashes($language['name']); ?>')" 
                                                        class="btn btn-danger btn-sm">Delete</button>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Edit Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
        <span class="modal-close" onclick="closeModal()">&times;</span>
            <h3>Edit Programming Language</h3>
            <form method="POST" id="editForm">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" id="editId">
                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                
                <div class="form-group">
                    <label for="editName" class="form-label">Language Name: *</label>
                    <input type="text" name="name" id="editName" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="editDescription" class="form-label">Description:</label>
                    <textarea name="description" id="editDescription" class="form-control textarea"></textarea>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-primary">Update Language</button>
                    <button type="button" class="btn btn-secondary" onclick="closeModal()">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <script src="/code-templates-website/public/js/js/admin-manage-languages.js"></script>
<?php include __DIR__ . '/../../src/partials/footer.php'; ?>

