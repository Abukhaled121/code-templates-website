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
    redirect('my-codes.php');
}

// Get code details
$code = getCodeById($code_id);

if (!$code) {
    setFlashMessage('danger', 'Code template not found');
    redirect('my-codes.php');
}

// Check if the developer owns this code
if ($code['developer_id'] != $_SESSION['developer_id']) {
    setFlashMessage('danger', 'You can only edit your own code templates');
    redirect('my-codes.php');
}

// Get languages and categories for dropdowns
$languages = getProgrammingLanguages();
$categories = getCategories();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = sanitize($_POST['title']);
    $description = sanitize($_POST['description']);
    $code_content = $_POST['code']; // Don't sanitize code content
    $language_id = (int)$_POST['language_id'];
    $category_id = (int)$_POST['category_id'];
    $date = $_POST['date'];
    
    // Validation
    $errors = [];
    
    if (empty($title)) {
        $errors[] = 'Title is required';
    }
    
    if (empty($code_content)) {
        $errors[] = 'Code content is required';
    }
    
    if (!$language_id) {
        $errors[] = 'Please select a programming language';
    }
    
    if (!$category_id) {
        $errors[] = 'Please select a category';
    }
    
    if (empty($date)) {
        $errors[] = 'Date is required';
    }
    
    if (empty($errors)) {
        // Update code template
        $db->query('UPDATE code SET title = :title, description = :description, code = :code, 
                    language_id = :language_id, category_id = :category_id, date = :date 
                    WHERE id = :id AND developer_id = :developer_id');
        $db->bind(':title', $title);
        $db->bind(':description', $description);
        $db->bind(':code', $code_content);
        $db->bind(':language_id', $language_id);
        $db->bind(':category_id', $category_id);
        $db->bind(':date', $date);
        $db->bind(':id', $code_id);
        $db->bind(':developer_id', $_SESSION['developer_id']);
        
        if ($db->execute()) {
            setFlashMessage('success', 'Code template updated successfully!');
            redirect('my-codes.php');
        } else {
            setFlashMessage('danger', 'Failed to update code template. Please try again.');
        }
    } else {
        setFlashMessage('danger', implode('<br>', $errors));
    }
}

$pageTitle = 'Edit Code Template - ' . SITE_NAME;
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
            <?php echo $flashMessage['message']; ?>
        </div>
        <?php endif; ?>

        <!-- Breadcrumb -->
        <div class="breadcrumb-back">
            <a href="my-codes.php">← Back to My Codes</a>
        </div>

        <div class="edit-code-layout">
            <!-- Guidelines -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Editing Guidelines</h3>
                </div>
                <div class="card-body">
                    <h4>When editing your code:</h4>
                    <ul class="guidelines-list">
                        <li><strong>Review your changes</strong> before saving</li>
                        <li><strong>Test your updated code</strong> to ensure it still works</li>
                        <li><strong>Update the description</strong> if the functionality has changed</li>
                        <li><strong>Check the language and category</strong> are still appropriate</li>
                        <li><strong>Improve code quality</strong> if you've learned better practices</li>
                    </ul>
                    
                    <div class="guidelines-note">
                        <strong>Note:</strong> Your changes will be immediately visible to all developers. Make sure your updates improve the code quality.
                    </div>
                </div>
            </div>

            <!-- Edit Code Form -->
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Edit Code Template</h2>
                </div>
                <div class="card-body">
                    <form method="POST" data-validate>
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                        
                        <div class="form-group">
                            <label for="title" class="form-label">Title: *</label>
                            <input type="text" name="title" id="title" class="form-control" required 
                                   value="<?php echo escape($code['title']); ?>"
                                   placeholder="e.g., PHP Login Form with Session Management">
                        </div>

                        <div class="form-group">
                            <label for="language_id" class="form-label">Programming Language: *</label>
                            <select name="language_id" id="language_id" class="form-control" required>
                                <option value="">Select a programming language</option>
                                <?php foreach ($languages as $language): ?>
                                    <option value="<?php echo $language['id']; ?>" 
                                            <?php echo $code['language_id'] == $language['id'] ? 'selected' : ''; ?>>
                                        <?php echo escape($language['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="category_id" class="form-label">Category: *</label>
                            <select name="category_id" id="category_id" class="form-control" required>
                                <option value="">Select a category</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?php echo $category['id']; ?>" 
                                            <?php echo $code['category_id'] == $category['id'] ? 'selected' : ''; ?>>
                                        <?php echo escape($category['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="date" class="form-label">Date: *</label>
                            <input type="date" name="date" id="date" class="form-control" required 
                                   value="<?php echo $code['date']; ?>">
                        </div>

                        <div class="form-group">
                            <label for="description" class="form-label">Description:</label>
                            <textarea name="description" id="description" class="form-control textarea" 
                                      placeholder="Describe what this code does, how to use it, and any important notes..."><?php echo escape($code['description']); ?></textarea>
                        </div>

                        <div class="form-group">
                            <label for="code" class="form-label">Code: *</label>
                            <textarea name="code" id="code" class="form-control code-input" required 
                                      placeholder="Paste your code here..."><?php echo escape($code['code']); ?></textarea>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">Update Code Template</button>
                            <a href="my-codes.php" class="btn btn-secondary">Cancel</a>
                            <a href="view-code.php?id=<?php echo $code['id']; ?>" class="btn btn-info">View Template</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<script src="/code-templates-website/public/js/js/developer-edit-code.js"></script>
<?php include __DIR__ . '/../../src/partials/footer.php'; ?> 