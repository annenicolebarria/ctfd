<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();

$database = new Database();
$conn = $database->getConnection();
$user = getCurrentUser();
$pageTitle = 'Browse Items';

// Get search filters
$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? '';
$type = $_GET['type'] ?? 'lost'; // lost or found

// Get items based on type
try {
    if ($type === 'found') {
        $sql = "SELECT f.*, u.first_name, u.last_name, loc.location_name, loc.building_name 
                FROM found_items f
                INNER JOIN users u ON f.user_id = u.user_id
                LEFT JOIN locations loc ON f.location_id = loc.location_id
                WHERE f.status = 'available'";

        if ($search) {
            $sql .= " AND (f.item_name LIKE :search OR f.description LIKE :search)";
        }
        if ($category) {
            $sql .= " AND f.category = :category";
        }
        $sql .= " ORDER BY f.created_at DESC";
    } else {
        $sql = "SELECT l.*, u.first_name, u.last_name, loc.location_name, loc.building_name 
                FROM lost_items l
                INNER JOIN users u ON l.user_id = u.user_id
                LEFT JOIN locations loc ON l.location_id = loc.location_id
                WHERE l.status != 'cancelled'";

        if ($search) {
            $sql .= " AND (l.item_name LIKE :search OR l.description LIKE :search)";
        }
        if ($category) {
            $sql .= " AND l.category = :category";
        }
        $sql .= " ORDER BY l.created_at DESC";
    }

    $stmt = $conn->prepare($sql);
    $params = [];
    if ($search) {
        $params[':search'] = '%' . $search . '%';
    }
    if ($category) {
        $params[':category'] = $category;
    }
    $stmt->execute($params);
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $items = [];
}

// Get categories
$categories = ['Electronics', 'Books', 'Clothing', 'Accessories', 'Documents', 'Keys', 'Bags', 'Others'];

include 'includes/header.php';
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1><i class="fas fa-search"></i> Browse Items</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <!-- Filters -->
            <div class="card">
                <div class="card-body">
                    <form method="GET" class="row">
                        <div class="col-md-2">
                            <select name="type" class="form-control" onchange="this.form.submit()">
                                <option value="lost" <?php echo $type == 'lost' ? 'selected' : ''; ?>>Lost Items</option>
                                <option value="found" <?php echo $type == 'found' ? 'selected' : ''; ?>>Found Items
                                </option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select name="category" class="form-control">
                                <option value="">All Categories</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat; ?>" <?php echo $category == $cat ? 'selected' : ''; ?>>
                                        <?php echo $cat; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-5">
                            <input type="text" name="search" class="form-control" placeholder="Search items..."
                                value="<?php echo htmlspecialchars($search); ?>">
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary btn-block">
                                <i class="fas fa-search"></i> Search
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Items Grid -->
            <div class="row">
                <?php if (empty($items)): ?>
                    <div class="col-12">
                        <div class="alert alert-info text-center">
                            <i class="fas fa-info-circle"></i> No items found matching your criteria.
                        </div>
                    </div>
                <?php else: ?>
                    <?php foreach ($items as $item): ?>
                        <div class="col-md-4 col-lg-3 mb-4">
                            <div class="card h-100">
                                <?php
                                $imagePath = $item['image_path'] ?? '';
                                if ($imagePath): ?>
                                    <img src="<?php echo SITE_URL . $imagePath; ?>" class="card-img-top"
                                        style="height: 180px; object-fit: cover;">
                                <?php else: ?>
                                    <div class="bg-light text-center"
                                        style="height: 180px; display: flex; align-items: center; justify-content: center;">
                                        <i class="fas fa-image fa-3x text-muted"></i>
                                    </div>
                                <?php endif; ?>
                                <div class="card-body p-3">
                                    <h6 class="card-title mb-2"><?php echo htmlspecialchars($item['item_name']); ?></h6>
                                    <p class="card-text mb-1">
                                        <small class="text-muted">
                                            <i class="fas fa-tag"></i> <?php echo htmlspecialchars($item['category']); ?>
                                        </small>
                                    </p>
                                    <p class="card-text mb-1">
                                        <small class="text-muted">
                                            <i class="fas fa-map-marker-alt"></i>
                                            <?php echo htmlspecialchars($item['location_name'] ?? 'N/A'); ?>
                                        </small>
                                    </p>
                                    <p class="card-text mb-2">
                                        <small class="text-muted">
                                            <i class="fas fa-calendar"></i>
                                            <?php
                                            $dateField = $type === 'found' ? 'date_found' : 'date_lost';
                                            echo date('M d, Y', strtotime($item[$dateField]));
                                            ?>
                                        </small>
                                    </p>
                                    <span class="badge badge-<?php echo $type === 'found' ? 'success' : 'warning'; ?>">
                                        <?php echo $type === 'found' ? 'Found' : 'Lost'; ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>
</div>

<?php include 'includes/footer.php'; ?>