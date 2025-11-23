<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();
requireRole('admin');

$database = new Database();
$conn = $database->getConnection();
$user = getCurrentUser();

$pageTitle = 'Chatbot FAQs';

// Get all FAQs
try {
    $sql = "SELECT * FROM chatbot_faqs ORDER BY category, faq_id";
    $stmt = $conn->query($sql);
    $faqs = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $faqs = [];
}

include 'includes/header.php';
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1><i class="fas fa-robot"></i> Chatbot FAQs</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item active">Chatbot FAQs</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Manage FAQ Responses</h3>
                    <button class="btn btn-primary btn-sm float-right" onclick="addFAQ()">
                        <i class="fas fa-plus"></i> Add FAQ
                    </button>
                </div>
                <div class="card-body">
                    <table id="faqsTable" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Category</th>
                                <th>Question</th>
                                <th>Answer</th>
                                <th>Keywords</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($faqs as $faq): ?>
                                <tr>
                                    <td><?php echo $faq['faq_id']; ?></td>
                                    <td><span
                                            class="badge badge-info"><?php echo htmlspecialchars($faq['category']); ?></span>
                                    </td>
                                    <td><?php echo htmlspecialchars(substr($faq['question'], 0, 50)) . '...'; ?></td>
                                    <td><?php echo htmlspecialchars(substr($faq['answer'], 0, 50)) . '...'; ?></td>
                                    <td><small><?php echo htmlspecialchars($faq['keywords'] ?? 'N/A'); ?></small></td>
                                    <td>
                                        <button class="btn btn-sm btn-warning"
                                            onclick="editFAQ(<?php echo $faq['faq_id']; ?>)">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-danger"
                                            onclick="deleteFAQ(<?php echo $faq['faq_id']; ?>)">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>

<?php include 'includes/footer.php'; ?>

<script>
    $(document).ready(function () {
        $('#faqsTable').DataTable({
            "responsive": true,
            "lengthChange": true,
            "autoWidth": false
        });
    });

    function addFAQ() {
        alert('Add FAQ feature - coming soon');
    }

    function editFAQ(id) {
        alert('Edit FAQ: ' + id);
    }

    function deleteFAQ(id) {
        if (confirm('Delete this FAQ?')) {
            alert('Delete FAQ: ' + id);
        }
    }
</script>