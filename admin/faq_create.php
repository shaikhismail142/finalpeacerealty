<?php
require_once 'config/db.php';

$edit_mode = false;
$faq_data = [
    'question' => '',
    'answer' => '',
    'category' => '',
    'display_order' => 0,
    'is_active' => 1
];

// Check if editing
if (isset($_GET['id'])) {
    $edit_mode = true;
    $conn = getDBConnection();
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("SELECT * FROM faqs WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $faq_data = $result->fetch_assoc();
    } else {
        header("Location: faq_list.php");
        exit();
    }
    $stmt->close();
    closeDBConnection($conn);
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn = getDBConnection();
    
    $question = sanitize($_POST['question']);
    $answer = sanitize($_POST['answer']);
    $category = sanitize($_POST['category']);
    $display_order = intval($_POST['display_order']);
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    if ($edit_mode && isset($_POST['id'])) {
        // Update existing FAQ
        $id = intval($_POST['id']);
        $stmt = $conn->prepare("UPDATE faqs SET question = ?, answer = ?, category = ?, display_order = ?, is_active = ? WHERE id = ?");
        $stmt->bind_param("sssiii", $question, $answer, $category, $display_order, $is_active, $id);
    } else {
        // Insert new FAQ
        $stmt = $conn->prepare("INSERT INTO faqs (question, answer, category, display_order, is_active) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssii", $question, $answer, $category, $display_order, $is_active);
    }
    
    if ($stmt->execute()) {
        $stmt->close();
        closeDBConnection($conn);
        header("Location: faq_list.php?success=" . ($edit_mode ? 'updated' : 'created'));
        exit();
    } else {
        $error = "Error saving FAQ. Please try again.";
    }
    
    $stmt->close();
    closeDBConnection($conn);
}

// Get existing categories
$conn = getDBConnection();
$categories = $conn->query("SELECT DISTINCT category FROM faqs ORDER BY category");
closeDBConnection($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $edit_mode ? 'Edit' : 'Create'; ?> FAQ - Peace Realty</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="container-fluid">
            <span class="navbar-brand">Peace Realty Admin</span>
            <div>
                <i class="nav-icon fas fa-bell"></i>
                <i class="nav-icon fas fa-user-circle"></i>
                <i class="nav-icon fas fa-bars d-md-none" id="mobileSidebarToggle"></i>
            </div>
        </div>
    </nav>

    <!-- Sidebar Overlay for Mobile -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Admin Sidebar -->
    <div class="admin-sidebar" id="adminSidebar">
        <a href="dashboard.php">
            <i class="fas fa-home"></i>
            <span>Dashboard</span>
        </a>
        <a href="properties.php">
            <i class="fas fa-building"></i>
            <span>Properties</span>
        </a>
        <a href="faq_list.php" class="active">
            <i class="fas fa-question-circle"></i>
            <span>FAQs</span>
        </a>
        <a href="users.php">
            <i class="fas fa-users"></i>
            <span>Users</span>
        </a>
        <a href="settings.php">
            <i class="fas fa-cog"></i>
            <span>Settings</span>
        </a>
    </div>

    <!-- Main Content -->
    <div class="admin-content">
        <!-- Back Link -->
        <a href="faq_list.php" class="back-link">
            <i class="fas fa-arrow-left"></i> Back to FAQs
        </a>

        <!-- Page Header -->
        <h2 class="form-heading"><?php echo $edit_mode ? 'Edit' : 'Create New'; ?> FAQ</h2>
        <p class="form-subheading">
            <?php echo $edit_mode ? 'Update the FAQ details below' : 'Fill in the details to create a new FAQ'; ?>
        </p>

        <?php if (isset($error)): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?php echo $error; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <!-- FAQ Form -->
        <div class="property-card">
            <form method="POST" action="" id="faqForm">
                <?php if ($edit_mode): ?>
                <input type="hidden" name="id" value="<?php echo $faq_data['id']; ?>">
                <?php endif; ?>

                <div class="row">
                    <!-- Question -->
                    <div class="col-12 mb-4">
                        <label class="form-label-custom">Question <span class="text-danger">*</span></label>
                        <input type="text" 
                               name="question" 
                               class="form-control" 
                               placeholder="Enter the FAQ question" 
                               value="<?php echo htmlspecialchars($faq_data['question']); ?>"
                               required
                               maxlength="500">
                        <small class="form-label-sm">Maximum 500 characters</small>
                    </div>

                    <!-- Answer -->
                    <div class="col-12 mb-4">
                        <label class="form-label-custom">Answer <span class="text-danger">*</span></label>
                        <textarea name="answer" 
                                  class="form-control" 
                                  rows="6" 
                                  placeholder="Enter the detailed answer"
                                  required><?php echo htmlspecialchars($faq_data['answer']); ?></textarea>
                        <small class="form-label-sm">Provide a clear and comprehensive answer</small>
                    </div>

                    <!-- Category -->
                    <div class="col-md-6 mb-4">
                        <label class="form-label-custom">Category <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="text" 
                                   name="category" 
                                   id="categoryInput"
                                   class="form-control" 
                                   placeholder="Enter or select category" 
                                   value="<?php echo htmlspecialchars($faq_data['category']); ?>"
                                   required
                                   list="categoryList">
                            <button class="btn btn-outline-secondary dropdown-toggle" 
                                    type="button" 
                                    data-bs-toggle="dropdown">
                                <i class="fas fa-list"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <?php if ($categories->num_rows > 0): ?>
                                    <?php while ($cat = $categories->fetch_assoc()): ?>
                                    <li>
                                        <a class="dropdown-item category-option" 
                                           href="#"
                                           data-category="<?php echo htmlspecialchars($cat['category']); ?>">
                                            <?php echo htmlspecialchars($cat['category']); ?>
                                        </a>
                                    </li>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <li><span class="dropdown-item text-muted">No categories yet</span></li>
                                <?php endif; ?>
                            </ul>
                        </div>
                        <small class="form-label-sm">Common categories: Property Listing, Payment, Support</small>
                    </div>

                    <!-- Display Order -->
                    <div class="col-md-6 mb-4">
                        <label class="form-label-custom">Display Order</label>
                        <input type="number" 
                               name="display_order" 
                               class="form-control" 
                               placeholder="0" 
                               value="<?php echo $faq_data['display_order']; ?>"
                               min="0">
                        <small class="form-label-sm">Lower numbers appear first (0 = highest priority)</small>
                    </div>

                    <!-- Status -->
                    <div class="col-12 mb-4">
                        <div class="form-check">
                            <input class="form-check-input" 
                                   type="checkbox" 
                                   name="is_active" 
                                   id="isActive"
                                   <?php echo $faq_data['is_active'] ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="isActive">
                                <strong>Active</strong> - Display this FAQ on the website
                            </label>
                        </div>
                    </div>

                    <!-- Preview Section -->
                    <div class="col-12 mb-4">
                        <div class="alert alert-info">
                            <h6><i class="fas fa-eye"></i> Preview</h6>
                            <div id="previewQuestion" class="mb-2">
                                <strong>Q: </strong><span class="text-muted">Enter a question above</span>
                            </div>
                            <div id="previewAnswer">
                                <strong>A: </strong><span class="text-muted">Enter an answer above</span>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="col-12">
                        <div class="d-flex gap-2 flex-column flex-md-row">
                            <button type="submit" class="btn btn-cta flex-grow-1">
                                <i class="fas fa-save"></i> 
                                <?php echo $edit_mode ? 'Update FAQ' : 'Create FAQ'; ?>
                            </button>
                            <a href="faq_list.php" class="btn btn-outline-secondary flex-grow-1">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Mobile sidebar toggle
        const mobileSidebarToggle = document.getElementById('mobileSidebarToggle');
        const adminSidebar = document.getElementById('adminSidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');

        mobileSidebarToggle?.addEventListener('click', () => {
            adminSidebar.classList.toggle('show');
            sidebarOverlay.classList.toggle('show');
        });

        sidebarOverlay?.addEventListener('click', () => {
            adminSidebar.classList.remove('show');
            sidebarOverlay.classList.remove('show');
        });

        // Category selection from dropdown
        document.querySelectorAll('.category-option').forEach(option => {
            option.addEventListener('click', (e) => {
                e.preventDefault();
                const category = e.target.getAttribute('data-category');
                document.getElementById('categoryInput').value = category;
                updatePreview();
            });
        });

        // Live preview
        const questionInput = document.querySelector('input[name="question"]');
        const answerInput = document.querySelector('textarea[name="answer"]');
        const previewQuestion = document.getElementById('previewQuestion');
        const previewAnswer = document.getElementById('previewAnswer');

        function updatePreview() {
            const question = questionInput.value.trim();
            const answer = answerInput.value.trim();
            
            previewQuestion.innerHTML = question 
                ? `<strong>Q: </strong>${escapeHtml(question)}`
                : '<strong>Q: </strong><span class="text-muted">Enter a question above</span>';
            
            previewAnswer.innerHTML = answer 
                ? `<strong>A: </strong>${escapeHtml(answer)}`
                : '<strong>A: </strong><span class="text-muted">Enter an answer above</span>';
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        questionInput?.addEventListener('input', updatePreview);
        answerInput?.addEventListener('input', updatePreview);

        // Initial preview update
        updatePreview();

        // Form validation
        document.getElementById('faqForm').addEventListener('submit', (e) => {
            const question = questionInput.value.trim();
            const answer = answerInput.value.trim();
            const category = document.getElementById('categoryInput').value.trim();

            if (!question || !answer || !category) {
                e.preventDefault();
                alert('Please fill in all required fields (Question, Answer, and Category)');
                return false;
            }

            if (question.length > 500) {
                e.preventDefault();
                alert('Question must be 500 characters or less');
                return false;
            }
        });
    </script>
</body>
</html>