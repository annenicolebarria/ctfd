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
    $foundDate = sanitizeInput($_POST['found_date']);
    $foundTime = sanitizeInput($_POST['found_time']);
    $locationId = sanitizeInput($_POST['location_id']);
    $locationDescription = sanitizeInput($_POST['location_description']);

    if (empty($itemName) || empty($category) || empty($foundDate)) {
        $error = 'Please fill in all required fields';
    } else {
        try {
            $conn->beginTransaction();

            // Handle image upload
            $imagePath = null;
            $imageFeatures = null;

            if (isset($_FILES['item_image']) && $_FILES['item_image']['error'] === UPLOAD_ERR_OK) {
                $uploadResult = uploadFile($_FILES['item_image'], UPLOAD_DIR . 'found/');

                if ($uploadResult['success']) {
                    $imagePath = 'uploads/found/' . $uploadResult['filename'];

                    require_once __DIR__ . '/../includes/ai-matching.php';
                    $imageFeatures = extractImageFeatures($uploadResult['filepath']);
                } else {
                    throw new Exception($uploadResult['message']);
                }
            }

            // Insert found item
            $sql = "INSERT INTO found_items (user_id, item_name, category, description, found_date, found_time, 
                    location_id, location_description, image_path, image_features, status) 
                    VALUES (:user_id, :item_name, :category, :description, :found_date, :found_time, 
                    :location_id, :location_description, :image_path, :image_features, 'available')";

            $stmt = $conn->prepare($sql);
            $stmt->execute([
                ':user_id' => $user['user_id'],
                ':item_name' => $itemName,
                ':category' => $category,
                ':description' => $description,
                ':found_date' => $foundDate,
                ':found_time' => $foundTime,
                ':location_id' => $locationId ?: null,
                ':location_description' => $locationDescription,
                ':image_path' => $imagePath,
                ':image_features' => $imageFeatures
            ]);

            $foundItemId = $conn->lastInsertId();

            logAudit($conn, $user['user_id'], 'Submit found item', 'found_items', $foundItemId);

            // Trigger AI matching
            require_once __DIR__ . '/../includes/ai-matching.php';
            $matches = findMatches($conn, $foundItemId, 'found');

            $conn->commit();

            // Send notification
            require_once __DIR__ . '/../includes/email-notification.php';
            sendFoundItemConfirmation($user['email'], $itemName, $foundItemId);

            if (count($matches) > 0) {
                redirect(
                    SITE_URL . 'user/found-items.php',
                    'Found item submitted successfully! ' . count($matches) . ' potential match(es) found.',
                    'success'
                );
            } else {
                redirect(
                    SITE_URL . 'user/found-items.php',
                    'Found item submitted successfully! We will notify potential owners.',
                    'success'
                );
            }

        } catch (Exception $e) {
            $conn->rollBack();
            $error = 'Error submitting found item: ' . $e->getMessage();
            error_log("Submit found item error: " . $e->getMessage());
        }
    }
}

$pageTitle = 'Submit Found Item';
include 'includes/header.php';
?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Submit Found Item</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
                        <li class="breadcrumb-item active">Submit Found Item</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-8">
                    <div class="card card-success">
                        <div class="card-header">
                            <h3 class="card-title">Found Item Details</h3>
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
                                        More details help identify the rightful owner
                                    </small>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Date Found <span class="text-danger">*</span></label>
                                            <input type="date" class="form-control" name="found_date"
                                                max="<?php echo date('Y-m-d'); ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Time Found (approximate)</label>
                                            <input type="time" class="form-control" name="found_time">
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label>Location Where Found</label>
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
                                        placeholder="Provide specific details about where you found the item"></textarea>
                                </div>

                                <div class="form-group">
                                    <label>Upload Photo</label>
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" id="itemImage" name="item_image"
                                            accept="image/*">
                                        <label class="custom-file-label" for="itemImage">Choose file</label>
                                    </div>
                                    <small class="form-text text-muted">
                                        Upload a clear photo to help identify the owner (Max 5MB)
                                    </small>
                                    <div id="imagePreview" class="mt-3" style="display:none;">
                                        <img id="previewImg" src="" class="img-fluid" style="max-height: 300px;">
                                    </div>
                                </div>
                            </div>

                            <div class="card-footer">
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-save"></i> Submit Found Item
                                </button>
                                <a href="found-items.php" class="btn btn-default">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card card-info">
                        <div class="card-header">
                            <h3 class="card-title">Thank You for Your Honesty!</h3>
                        </div>
                        <div class="card-body">
                            <p>By submitting this found item, you're helping reunite someone with their belongings.</p>
                            <ul class="fa-ul">
                                <li><span class="fa-li"><i class="fas fa-check text-success"></i></span>
                                    Provide detailed description
                                </li>
                                <li><span class="fa-li"><i class="fas fa-check text-success"></i></span>
                                    Upload clear photos
                                </li>
                                <li><span class="fa-li"><i class="fas fa-check text-success"></i></span>
                                    Specify exact location
                                </li>
                                <li><span class="fa-li"><i class="fas fa-check text-success"></i></span>
                                    Our AI will find potential owners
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
                                <li>Item is logged in our system</li>
                                <li>AI searches for matching lost reports</li>
                                <li>Potential owners are notified</li>
                                <li>Admin verifies ownership</li>
                                <li>Item is claimed at Security Office</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
    $(document).ready(function () {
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

<?php include 'includes/footer.php'; ?>