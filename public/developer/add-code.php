<?php
require_once __DIR__ . '/../../src/includes/config.php';
require_once __DIR__ . '/../../src/includes/functions.php';

// Check if developer is logged in
if (!isLoggedIn('developer')) {
    redirect('../index.php');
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
        // Insert code template
        $db->query('INSERT INTO code (title, description, code, language_id, category_id, date, developer_id) 
                    VALUES (:title, :description, :code, :language_id, :category_id, :date, :developer_id)');
        $db->bind(':title', $title);
        $db->bind(':description', $description);
        $db->bind(':code', $code_content);
        $db->bind(':language_id', $language_id);
        $db->bind(':category_id', $category_id);
        $db->bind(':date', $date);
        $db->bind(':developer_id', $_SESSION['developer_id']);
        
        if ($db->execute()) {
            setFlashMessage('success', 'Code template added successfully!');
            redirect('my-codes.php');
        } else {
            setFlashMessage('danger', 'Failed to add code template. Please try again.');
        }
    } else {
        setFlashMessage('danger', implode('<br>', $errors));
    }
}

$pageTitle = 'Add Code Template - ' . SITE_NAME;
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
                <a href="dashboard.php">← Back to Dashboard</a>
            </div>

            <div class="add-code-layout">
                <!-- Guidelines -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Submission Guidelines</h3>
                    </div>
                    <div class="card-body">
                        <h4>Before submitting your code:</h4>
                        <ul class="guidelines-list">
                            <li><strong>Choose a descriptive title</strong> that clearly explains what the code does</li>
                            <li><strong>Select the correct language and category</strong> to help others find your code</li>
                            <li><strong>Write a clear description</strong> explaining the purpose and usage</li>
                            <li><strong>Test your code</strong> to ensure it works correctly</li>
                            <li><strong>Add comments</strong> in your code to explain complex parts</li>
                            <li><strong>Format your code properly</strong> with proper indentation</li>
                        </ul>
                        
                        <h4>Code Quality Tips:</h4>
                        <ul class="guidelines-list">
                            <li>Use meaningful variable names</li>
                            <li>Include error handling where appropriate</li>
                            <li>Keep functions/methods focused on single tasks</li>
                            <li>Remove any sensitive information (passwords, API keys)</li>
                        </ul>
                        
                        <div class="guidelines-note">
                            <strong>Note:</strong> Your submission will be visible to all developers. Make sure your code is helpful and follows best practices.
                        </div>
                    </div>
                </div>

                <!-- Add Code Form -->
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">Add New Code Template</h2>
                    </div>
                    <div class="card-body">
                        <form method="POST" data-validate>
                            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                            
                            <div class="form-group">
                                <label for="title" class="form-label">Title: *</label>
                                <input type="text" name="title" id="title" class="form-control" required 
                                       value="<?php echo isset($_POST['title']) ? escape($_POST['title']) : ''; ?>"
                                       placeholder="e.g., PHP Login Form with Session Management">
                            </div>

                            <div class="form-group">
                                <label for="language_id" class="form-label">Programming Language: *</label>
                                <select name="language_id" id="language_id" class="form-control" required>
                                    <option value="">Select a programming language</option>
                                    <?php foreach ($languages as $language): ?>
                                        <option value="<?php echo $language['id']; ?>" 
                                                <?php echo (isset($_POST['language_id']) && $_POST['language_id'] == $language['id']) ? 'selected' : ''; ?>>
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
                                                <?php echo (isset($_POST['category_id']) && $_POST['category_id'] == $category['id']) ? 'selected' : ''; ?>>
                                            <?php echo escape($category['name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="date" class="form-label">Date: *</label>
                                <input type="date" name="date" id="date" class="form-control" required 
                                       value="<?php echo isset($_POST['date']) ? $_POST['date'] : date('Y-m-d'); ?>">
                            </div>

                            <div class="form-group">
                                <label for="description" class="form-label">Description:</label>
                                <textarea name="description" id="description" class="form-control textarea" 
                                          placeholder="Describe what this code does, how to use it, and any important notes..."><?php echo isset($_POST['description']) ? escape($_POST['description']) : ''; ?></textarea>
                            </div>

                            <div class="form-group">
                                <label for="code" class="form-label">Code: *</label>
                                <textarea name="code" id="code" class="form-control code-input" required 
                                          placeholder="Paste your code here..."><?php echo isset($_POST['code']) ? escape($_POST['code']) : ''; ?></textarea>
                            </div>

                            <div class="form-group">
                                <button type="submit" class="btn btn-primary">Add Code Template</button>
                                <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="/code-templates-website/public/js/js/developer-add-code.js"></script>

<?php include __DIR__ . '/../../src/partials/footer.php'; ?>

