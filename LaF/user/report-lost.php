<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();
requireRole(['student', 'faculty', 'staff']);

$database = new Database();
$conn = $database->getConnection();
$user = getCurrentUser();

$error = '';
$success = '';
// Check for success message from redirect
if (isset($_GET['success']) && $_GET['success'] === '1' && isset($_GET['msg'])) {
    $success = htmlspecialchars($_GET['msg']);
}

// Get locations for dropdown
try {
    $stmt = $conn->query("SELECT * FROM locations ORDER BY building_name, floor_number");
    $locations = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $locations = [];
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $itemName = sanitizeInput($_POST['item_name']);
    $category = sanitizeInput($_POST['category']);
    $description = sanitizeInput($_POST['description']);
    $lostDate = sanitizeInput($_POST['lost_date']);
    $lostTime = sanitizeInput($_POST['lost_time']);
    $locationId = sanitizeInput($_POST['location_id']);
    $locationDescription = sanitizeInput($_POST['location_description']);

    // Validation
    if (empty($itemName) || empty($category) || empty($lostDate)) {
        $error = 'Please fill in all required fields';
    } else {
        try {
            $conn->beginTransaction();

            // Handle image upload
            $imagePath = null;
            $imageFeatures = null;

            if (isset($_FILES['item_image']) && $_FILES['item_image']['error'] === UPLOAD_ERR_OK) {
                $uploadResult = uploadFile($_FILES['item_image'], UPLOAD_DIR . 'lost/');

                if ($uploadResult['success']) {
                    $imagePath = 'uploads/lost/' . $uploadResult['filename'];

                    // Extract image features for AI matching
                    require_once __DIR__ . '/../includes/ai-matching.php';
                    $imageFeatures = extractImageFeatures($uploadResult['filepath']);
                } else {
                    throw new Exception($uploadResult['message']);
                }
            }

            // Insert lost item
            $sql = "INSERT INTO lost_items (user_id, item_name, category, description, lost_date, lost_time, 
                    location_id, location_description, image_path, image_features, status) 
                    VALUES (:user_id, :item_name, :category, :description, :lost_date, :lost_time, 
                    :location_id, :location_description, :image_path, :image_features, 'pending')";

            $stmt = $conn->prepare($sql);
            $stmt->execute([
                ':user_id' => $user['user_id'],
                ':item_name' => $itemName,
                ':category' => $category,
                ':description' => $description,
                ':lost_date' => $lostDate,
                ':lost_time' => $lostTime,
                ':location_id' => $locationId ?: null,
                ':location_description' => $locationDescription,
                ':image_path' => $imagePath,
                ':image_features' => $imageFeatures
            ]);

            $lostItemId = $conn->lastInsertId();

            // Log audit
            try {
                logAudit($conn, $user['user_id'], 'Report lost item', 'lost_items', $lostItemId);
            } catch (Exception $e) {
                error_log("Audit log error: " . $e->getMessage());
            }

            $conn->commit();

            // Trigger AI matching in background (non-blocking)
            try {
                require_once __DIR__ . '/../includes/ai-matching.php';
                $matches = findMatches($conn, $lostItemId, 'lost');
                $matchCount = count($matches);
            } catch (Exception $e) {
                error_log("AI matching error: " . $e->getMessage());
                $matchCount = 0;
            }

            // Send notification (non-blocking)
            try {
                require_once __DIR__ . '/../includes/email-notification.php';
                sendLostItemConfirmation($user['email'], $itemName, $lostItemId);
            } catch (Exception $e) {
                error_log("Email notification error: " . $e->getMessage());
            }

            if ($matchCount > 0) {
                // Redirect to my-matches.php with modal popup
                header('Location: ' . SITE_URL . 'user/my-matches.php?success=1&msg=' . urlencode('Lost item reported successfully! ' . $matchCount . ' potential match(es) found.'));
                exit;
            } else {
                // Redirect to my-lost-items.php with modal popup
                header('Location: ' . SITE_URL . 'user/my-lost-items.php?success=1&msg=' . urlencode('Lost item reported successfully! We will notify you if any matches are found.'));
                exit;
            }

        } catch (Exception $e) {
            $conn->rollBack();
            $error = 'Error reporting lost item: ' . $e->getMessage();
            error_log("Report lost item error: " . $e->getMessage());
        }
    }
}

$pageTitle = 'Report Lost Item';
include 'includes/header.php';
?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Report Lost Item</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
                        <li class="breadcrumb-item active">Report Lost Item</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-8">
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">Lost Item Details</h3>
                        </div>

                        <?php if ($error): ?>
                            <div class="alert alert-danger alert-dismissible fade show m-3">
                                <button type="button" class="close" data-dismiss="alert">&times;</button>
                                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="" enctype="multipart/form-data">
                            <div class="card-body">
                                <div class="form-group">
                                    <label>Item Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="item_name"
                                        placeholder="e.g., Black iPhone 13" required>
                                </div>

                                <div class="form-group">
                                    <label>Category <span class="text-danger">*</span></label>
                                    <select class="form-control" name="category" required>
                                        <option value="">Select Category</option>
                                        <option value="Electronics">Electronics (Phone, Laptop, etc.)</option>
                                        <option value="ID/Cards">ID/Cards</option>
                                        <option value="Bags">Bags/Backpacks</option>
                                        <option value="Accessories">Accessories (Wallet, Keys, etc.)</option>
                                        <option value="Clothing">Clothing</option>
                                        <option value="Books">Books/Notebooks</option>
                                        <option value="Jewelry">Jewelry</option>
                                        <option value="Sports Equipment">Sports Equipment</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Description</label>
                                    <textarea class="form-control" name="description" rows="4"
                                        placeholder="Provide detailed description including color, brand, size, unique features, etc."></textarea>
                                    <small class="form-text text-muted">
                                        More details improve matching accuracy
                                    </small>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Date Lost <span class="text-danger">*</span></label>
                                            <input type="date" class="form-control" name="lost_date"
                                                max="<?php echo date('Y-m-d'); ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Time Lost (approximate)</label>
                                            <input type="time" class="form-control" name="lost_time">
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label>Location</label>
                                    <select class="form-control" name="location_id">
                                        <option value="">Select Location</option>
                                        <?php foreach ($locations as $loc): ?>
                                            <option value="<?php echo $loc['location_id']; ?>">
                                                <?php echo htmlspecialchars($loc['building_name'] . ' - ' .
                                                    ($loc['floor_number'] ? $loc['floor_number'] . ' - ' : '') .
                                                    $loc['room_number']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Additional Location Details</label>
                                    <textarea class="form-control" name="location_description" rows="2"
                                        placeholder="Provide specific details about where you lost the item"></textarea>
                                </div>

                                <div class="form-group">
                                    <label>Upload Photo</label>
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" id="itemImage" name="item_image"
                                            accept="image/*">
                                        <label class="custom-file-label" for="itemImage">Choose file</label>
                                    </div>
                                    <small class="form-text text-muted">
                                        Upload a clear photo to improve matching accuracy (Max 5MB)
                                    </small>
                                    <div id="imagePreview" class="mt-3" style="display:none;">
                                        <img id="previewImg" src="" class="img-fluid" style="max-height: 300px;">
                                    </div>
                                </div>
                            </div>

                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Submit Report
                                </button>
                                <a href="lost-items.php" class="btn btn-default">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card card-info">
                        <div class="card-header">
                            <h3 class="card-title">Tips for Better Results</h3>
                        </div>
                        <div class="card-body">
                            <ul class="fa-ul">
                                <li><span class="fa-li"><i class="fas fa-check text-success"></i></span>
                                    Provide as many details as possible
                                </li>
                                <li><span class="fa-li"><i class="fas fa-check text-success"></i></span>
                                    Upload a clear, well-lit photo
                                </li>
                                <li><span class="fa-li"><i class="fas fa-check text-success"></i></span>
                                    Be specific about the location
                                </li>
                                <li><span class="fa-li"><i class="fas fa-check text-success"></i></span>
                                    Include unique identifying features
                                </li>
                                <li><span class="fa-li"><i class="fas fa-check text-success"></i></span>
                                    Check your email for match notifications
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="card card-warning">
                        <div class="card-header">
                            <h3 class="card-title">What Happens Next?</h3>
                        </div>
                        <div class="card-body">
                            <ol>
                                <li>Your report is saved in the system</li>
                                <li>AI automatically searches for matching found items</li>
                                <li>You receive email alerts for potential matches</li>
                                <li>Review matches in your dashboard</li>
                                <li>Claim your item at the Security Office</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php include 'includes/footer.php'; ?>

<script>
    $(document).ready(function () {
        // Image preview
        $('#itemImage').change(function () {
            var file = this.files[0];
            if (file) {
                var reader = new FileReader();
                reader.onload = function (e) {
                    $('#previewImg').attr('src', e.target.result);
                    $('#imagePreview').show();
                };
                reader.readAsDataURL(file);
                $('.custom-file-label').text(file.name);
            }
        });
    });
</script>