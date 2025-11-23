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

$pageTitle = 'Locations';

// Get all locations
try {
    $sql = "SELECT * FROM locations ORDER BY building, location_name";
    $stmt = $conn->query($sql);
    $locations = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $locations = [];
}

include 'includes/header.php';
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1><i class="fas fa-map-marker-alt"></i> Locations</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item active">Locations</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Campus Locations</h3>
                    <button class="btn btn-primary btn-sm float-right" onclick="addLocation()">
                        <i class="fas fa-plus"></i> Add Location
                    </button>
                </div>
                <div class="card-body">
                    <table id="locationsTable" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Location Name</th>
                                <th>Building</th>
                                <th>Floor</th>
                                <th>Description</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($locations as $loc): ?>
                                <tr>
                                    <td><?php echo $loc['location_id']; ?></td>
                                    <td><?php echo htmlspecialchars($loc['location_name']); ?></td>
                                    <td><?php echo htmlspecialchars($loc['building'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($loc['floor_level'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($loc['description'] ?? 'N/A'); ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-warning"
                                            onclick="editLocation(<?php echo $loc['location_id']; ?>)">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-danger"
                                            onclick="deleteLocation(<?php echo $loc['location_id']; ?>)">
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
        $('#locationsTable').DataTable({
            "responsive": true,
            "lengthChange": true,
            "autoWidth": false
        });
    });

    function addLocation() {
        alert('Add location feature - coming soon');
    }

    function editLocation(id) {
        alert('Edit location: ' + id);
    }

    function deleteLocation(id) {
        if (confirm('Delete this location?')) {
            alert('Delete location: ' + id);
        }
    }
</script>