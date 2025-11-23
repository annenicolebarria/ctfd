<?php
require_once 'config.php';
requireLogin();

$user = getCurrentUser();

// Get all products grouped by category

$categories = [];
$catres = $conn->query("SELECT name FROM categories ORDER BY name");
while ($row = $catres->fetch_assoc()) {
    $categories[] = $row['name'];
}
$products_by_category = [];


$selected_category = isset($_GET['category_filter']) && in_array($_GET['category_filter'], $categories) ? $_GET['category_filter'] : '';
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$products_by_category = [];

if ($selected_category) {
    // Only show the selected category
    $query = "SELECT * FROM products WHERE category = ?";
    $types = "s";
    $params = [$selected_category];
    if ($search !== '') {
        $query .= " AND (name LIKE ? OR description LIKE ?)";
        $types .= "ss";
        $search_param = "%$search%";
        $params[] = $search_param;
        $params[] = $search_param;
    }
    $query .= " ORDER BY name";
    $stmt = $conn->prepare($query);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
    $products_by_category[$selected_category] = $result->fetch_all(MYSQLI_ASSOC);
} else {
    // Show all categories
    foreach ($categories as $category) {
        $query = "SELECT * FROM products WHERE category = ?";
        $types = "s";
        $params = [$category];
        if ($search !== '') {
            $query .= " AND (name LIKE ? OR description LIKE ?)";
            $types .= "ss";
            $search_param = "%$search%";
            $params[] = $search_param;
            $params[] = $search_param;
        }
        $query .= " ORDER BY name";
        $stmt = $conn->prepare($query);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();
        $products_by_category[$category] = $result->fetch_all(MYSQLI_ASSOC);
    }
}

// Get cart item count
$cart_count = 0;
if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cart_count += $item['quantity'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - School Store</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-brand">
                <h1>School Store Dashboard</h1>
            </div>
            <div class="nav-user">
                <span>Welcome, <?php echo htmlspecialchars($user['full_name']); ?>!</span>
            </div>
            <div class="nav-buttons">
                <a href="checkout.php" class="btn btn-primary" style="display: flex; align-items: center; gap: 0.5rem;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="white" viewBox="0 0 24 24"
                        style="vertical-align: middle;">
                        <path
                            d="M7 18c-1.104 0-2 .896-2 2s.896 2 2 2 2-.896 2-2-.896-2-2-2zm10 0c-1.104 0-2 .896-2 2s.896 2 2 2 2-.896 2-2-.896-2-2-2zm-12.293-2.707l1.414 1.414c.195.195.451.293.707.293h12c.256 0 .512-.098.707-.293l1.414-1.414c.391-.391.391-1.023 0-1.414l-1.414-1.414c-.195-.195-.451-.293-.707-.293h-12c-.256 0-.512.098-.707.293l-1.414 1.414c-.391.391-.391 1.023 0 1.414zm15.293-7.293v-2c0-1.104-.896-2-2-2h-2v-2c0-1.104-.896-2-2-2s-2 .896-2 2v2h-2c-1.104 0-2 .896-2 2v2h12zm-2-2h-8v2h8v-2z" />
                    </svg>
                    Cart
                    <?php if ($cart_count > 0): ?>
                        <span class="badge"><?php echo $cart_count; ?></span>
                    <?php endif; ?>
                </a>
                <div class="profile-dropdown" style="position: relative;">
                    <button class="profile-btn" onclick="toggleProfileDropdown(event)"
                        style="background: none; border: none; cursor: pointer; padding: 0.5rem 1rem; display: flex; align-items: center;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="white" viewBox="0 0 24 24">
                            <circle cx="12" cy="8" r="4" />
                            <path d="M12 14c-4.418 0-8 1.79-8 4v2h16v-2c0-2.21-3.582-4-8-4z" />
                        </svg>
                    </button>
                    <div class="profile-menu" id="profileMenu"
                        style="display:none; position: absolute; right: 0; top: 120%; background: #fff; color: #333; min-width: 150px; box-shadow: 0 2px 8px rgba(0,0,0,0.12); border-radius: 8px; overflow: hidden; z-index: 1001;">
                        <a href="/PHPdashboard/my_profile.php"
                            style="display:block; padding: 0.8rem 1.2rem; text-decoration:none; color:#333; font-weight:500;">My
                            Profile</a>
                        <a href="logout.php"
                            style="display:block; padding: 0.8rem 1.2rem; text-decoration:none; color:#e74c3c; font-weight:500;">Logout</a>
                    </div>
                </div>
                <style>
                    .profile-btn svg {
                        display: block;
                        pointer-events: none;
                    }

                    .profile-btn:focus {
                        outline: none;
                    }

                    .profile-menu a:hover {
                        background: #f0f4fa;
                    }
                </style>
                <script>
                    function toggleProfileDropdown(e) {
                        e.stopPropagation();
                        var menu = document.getElementById('profileMenu');
                        if (menu.style.display === 'block') {
                            menu.style.display = 'none';
                        } else {
                            menu.style.display = 'block';
                        }
                    }
                    document.addEventListener('click', function (e) {
                        var menu = document.getElementById('profileMenu');
                        if (menu && menu.style.display === 'block') {
                            menu.style.display = 'none';
                        }
                    });
                </script>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="dashboard-header">
            <div
                style="display: flex; flex-wrap: wrap; align-items: center; gap: 1rem; margin-bottom: 1.5rem; justify-content: center;">
                <form method="GET" action=""
                    style="display: flex; align-items: center; gap: 0.5rem; width: 1200px; max-width: 100%; background: #fff; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.07); padding: 1.2rem 2rem;">
                    <select name="category_filter" id="category_filter"
                        style="padding: 0.5rem 1rem; border-radius: 6px; border: 1px solid #ccc;">
                        <script>
                            document.addEventListener('DOMContentLoaded', function () {
                                var catSelect = document.getElementById('category_filter');
                                if (catSelect) {
                                    catSelect.addEventListener('change', function () {
                                        this.form.submit();
                                    });
                                }
                            });
                        </script>
                        <option value="">All Categories</option>
                        <?php foreach (
                            $categories as $cat): ?>
                            <option value="<?php echo htmlspecialchars($cat); ?>" <?php if ($selected_category === $cat)
                                   echo ' selected'; ?>><?php echo htmlspecialchars($cat); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div style="position:relative; display:flex; align-items:center; flex:1 1 auto;">
                        <input type="text" id="mainSearchInput" name="search" placeholder="Search products..."
                            value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>"
                            style="padding: 0.5rem 2.2rem 0.5rem 1rem; border-radius: 6px; border: 1px solid #ccc; min-width: 250px; width:100%;">
                        <button type="button" id="mainClearSearchBtn" title="Clear"
                            style="position:absolute; right:8px; background:none; border:none; cursor:pointer; font-size:1.3rem; color:#888; display:<?php echo (isset($_GET['search']) && $_GET['search'] !== '') ? 'block' : 'none'; ?>;">&times;</button>
                    </div>
                    <button type="submit" class="btn btn-primary" style="padding: 0.5rem 1.2rem;">Search</button>
                    <script>
                        // Show/hide clear button for main search
                        var mainSearchInput = document.getElementById('mainSearchInput');
                        var mainClearBtn = document.getElementById('mainClearSearchBtn');
                        if (mainSearchInput && mainClearBtn) {
                            mainSearchInput.addEventListener('input', function () {
                                mainClearBtn.style.display = this.value ? 'block' : 'none';
                            });
                            mainClearBtn.addEventListener('click', function () {
                                mainSearchInput.value = '';
                                mainClearBtn.style.display = 'none';
                                mainSearchInput.form.submit();
                            });
                        }
                    </script>
                </form>
            </div>
        </div>

        <?php
        $hasProducts = false;
        foreach ($products_by_category as $category => $products):
            if (!is_array($products) || count($products) === 0)
                continue;
            $hasProducts = true;
            ?>
            <section class="category-section">
                <h3 class="category-title"><?php echo htmlspecialchars($category); ?></h3>
                <div class="products-grid">
                    <?php foreach ($products as $product): ?>
                        <div class="product-card">
                            <div class="product-info">
                                <h4 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h4>
                                <p class="product-description"><?php echo htmlspecialchars($product['description']); ?></p>

                                <!-- Product Image moved below name/desc -->
                                <div class="product-image"
                                    style="margin: 0.5rem 0 1rem 0; display: flex; justify-content: center; align-items: center; background: #fff; border-radius: 8px; min-height: 220px;">
                                    <?php if ($product['name'] === 'PE Uniform Set'): ?>
                                        <img src="img/PE_set.jpg" alt="PE Uniform Set"
                                            style="max-width:220px; max-height:220px; width:auto; height:auto; display: block; margin: 0 auto;"
                                            onerror="this.src='img/placeholder.jpg'">
                                    <?php elseif ($product['name'] === 'School Pants - Blue'): ?>
                                        <img src="img/pants.jpg" alt="School Pants - Blue"
                                            style="max-width:220px; max-height:220px; width:auto; height:auto; display: block; margin: 0 auto;"
                                            onerror="this.src='img/placeholder.jpg'">
                                    <?php elseif ($product['name'] === 'School Polo Shirt - White'): ?>
                                        <img src="img/polo.jpg" alt="School Polo Shirt - White"
                                            style="max-width:220px; max-height:220px; width:auto; height:auto; display: block; margin: 0 auto;"
                                            onerror="this.src='img/placeholder.jpg'">
                                    <?php elseif ($product['name'] === 'School Shoes - Black'): ?>
                                        <img src="img/shoes.jpg" alt="School Shoes - Black"
                                            style="max-width:220px; max-height:220px; width:auto; height:auto; display: block; margin: 0 auto;"
                                            onerror="this.src='img/placeholder.jpg'">
                                    <?php elseif ($product['name'] === 'School Skirt - Plaid'): ?>
                                        <img src="img/skirt.png" alt="School Skirt - Plaid"
                                            style="max-width:220px; max-height:220px; width:auto; height:auto; display: block; margin: 0 auto;"
                                            onerror="this.src='img/placeholder.jpg'">
                                    <?php elseif ($product['name'] === 'English Grammar Book'): ?>
                                        <img src="img/egrammar.png" alt="English Grammar Book"
                                            style="max-width:220px; max-height:220px; width:auto; height:auto; display: block; margin: 0 auto;"
                                            onerror="this.src='img/placeholder.jpg'">
                                    <?php elseif ($product['name'] === 'Filipino Textbook'): ?>
                                        <img src="img/fil.png" alt="Filipino Textbook"
                                            style="max-width:220px; max-height:220px; width:auto; height:auto; display: block; margin: 0 auto;"
                                            onerror="this.src='img/placeholder.jpg'">
                                    <?php elseif ($product['name'] === 'History of the Philippines'): ?>
                                        <img src="img/history.jpg" alt="History of the Philippines"
                                            style="max-width:220px; max-height:220px; width:auto; height:auto; display: block; margin: 0 auto;"
                                            onerror="this.src='img/placeholder.jpg'">
                                    <?php elseif ($product['name'] === 'Mathematics Grade 10'): ?>
                                        <!-- removed extra stock text above image -->
                                        <img src="img/mathg10.jpg" alt="Mathematics Grade 10"
                                            style="max-width:220px; max-height:220px; width:auto; height:auto; display: block; margin: 0 auto;"
                                            onerror="this.src='img/placeholder.jpg'">
                                    <?php elseif ($product['name'] === 'Science Workbook'): ?>
                                        <!-- removed extra stock text above image -->
                                        <img src="img/science.jpg" alt="Science Workbook"
                                            style="max-width:220px; max-height:220px; width:auto; height:auto; display: block; margin: 0 auto;"
                                            onerror="this.src='img/placeholder.jpg'">
                                    <?php elseif ($product['name'] === 'Art Supplies Kit'): ?>
                                        <!-- removed extra stock text above image -->
                                        <img src="img/supplies.jpg" alt="Art Supplies Kit"
                                            style="max-width:220px; max-height:220px; width:auto; height:auto; display: block; margin: 0 auto;"
                                            onerror="this.src='img/placeholder.jpg'">
                                    <?php elseif ($product['name'] === 'Folder Organizer'): ?>
                                        <!-- removed extra stock text above image -->
                                        <img src="img/folder.jpg" alt="Folder Organizer"
                                            style="max-width:220px; max-height:220px; width:auto; height:auto; display: block; margin: 0 auto;"
                                            onerror="this.src='img/placeholder.jpg'">
                                    <?php elseif ($product['name'] === 'Notebook Set (5pcs)'): ?>
                                        <img src="img/notebook.jpg" alt="Notebook Set (5pcs)"
                                            style="max-width:220px; max-height:220px; width:auto; height:auto; display: block; margin: 0 auto;"
                                            onerror="this.src='img/placeholder.jpg'">
                                    <?php elseif ($product['name'] === 'Scientific Calculator'): ?>
                                        <img src="img/scientific.jpg" alt="Scientific Calculator"
                                            style="max-width:220px; max-height:220px; width:auto; height:auto; display: block; margin: 0 auto;"
                                            onerror="this.src='img/placeholder.jpg'">
                                    <?php elseif (!empty($product['image'])): ?>
                                        <img src="img/<?php echo htmlspecialchars($product['image']); ?>"
                                            alt="<?php echo htmlspecialchars($product['name']); ?>"
                                            style="max-width:220px; max-height:220px; width:auto; height:auto; display: block; margin: 0 auto;"
                                            onerror="this.src='img/placeholder.jpg'">
                                    <?php else: ?>
                                        <div class="image-placeholder">No Image</div>
                                    <?php endif; ?>
                                </div>

                                <div
                                    style="display: flex; flex-direction: column; gap: 0.2rem; flex: 1 1 auto; justify-content: flex-end;">
                                    <p class="product-price">₱<?php echo number_format($product['price'], 2); ?></p>
                                    <?php if ($product['stock'] == 0): ?>
                                        <p class="product-stock" style="color:red;font-weight:bold;">Out of Stock</p>
                                        <form class="add-to-cart-form">
                                            <button type="button" class="btn btn-add-cart" disabled>Add to Cart</button>
                                        </form>
                                    <?php else: ?>
                                        <p class="product-stock">Stock: <?php echo $product['stock']; ?> available</p>
                                        <form method="POST" action="cart.php" class="add-to-cart-form">
                                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                            <input type="hidden" name="action" value="add">
                                            <div class="quantity-selector">
                                                <label for="quantity_<?php echo $product['id']; ?>">Qty:</label>
                                                <input type="number" id="quantity_<?php echo $product['id']; ?>" name="quantity"
                                                    value="0" min="0" max="<?php echo $product['stock']; ?>" class="quantity-input"
                                                    onchange="toggleCartBtn(this)">
                                            </div>
                                            <button type="submit" class="btn btn-add-cart" disabled>Add to Cart</button>
                                            <script>
                                                function toggleCartBtn(input) {
                                                    var form = input.closest('form');
                                                    var btn = form.querySelector('.btn-add-cart');
                                                    if (parseInt(input.value, 10) >= 1) {
                                                        btn.disabled = false;
                                                    } else {
                                                        btn.disabled = true;
                                                    }
                                                }
                                                // On page load, ensure all Add to Cart buttons are disabled if qty < 1
                                                document.addEventListener('DOMContentLoaded', function () {
                                                    document.querySelectorAll('.add-to-cart-form').forEach(function (form) {
                                                        var input = form.querySelector('.quantity-input');
                                                        var btn = form.querySelector('.btn-add-cart');
                                                        if (input && btn) {
                                                            if (parseInt(input.value, 10) < 1) {
                                                                btn.disabled = true;
                                                            }
                                                        }
                                                    });
                                                });
                                            </script>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endforeach; ?>
        <?php if (!$hasProducts): ?>
            <div style="text-align:center; margin:2rem 0; color:#888; font-size:1.2rem;">No products found for your
                search/filter.</div>
        <?php endif; ?>
    </div>

    <!-- Modal Popup for Alerts -->
    <div id="customAlertModal"
        style="display:none; position:fixed; z-index:9999; left:0; top:0; width:100vw; height:100vh; background:rgba(0,0,0,0.3); justify-content:center; align-items:center;">
        <div
            style="background:#fff; padding:2rem 2.5rem; border-radius:10px; box-shadow:0 2px 16px rgba(0,0,0,0.15); min-width:260px; text-align:center;">
            <div id="customAlertMessage" style="font-size:1.1rem; margin-bottom:1.5rem;"></div>
            <button onclick="closeCustomAlert()"
                style="padding:0.5rem 1.5rem; background:#007bff; color:#fff; border:none; border-radius:5px; font-size:1rem; cursor:pointer;">OK</button>
        </div>
    </div>
    <script>
        function showCustomAlert(msg) {
            document.getElementById('customAlertMessage').innerText = msg.replace(/localhost/gi, '');
            document.getElementById('customAlertModal').style.display = 'flex';
        }
        function closeCustomAlert() {
            document.getElementById('customAlertModal').style.display = 'none';
        }
        // Replace all window.alert calls
        window.alert = showCustomAlert;
    </script>

    <!-- Custom Confirmation Modal -->
    <div id="customConfirmModal"
        style="display:none; position:fixed; z-index:9999; left:0; top:0; width:100vw; height:100vh; background:rgba(0,0,0,0.3); justify-content:center; align-items:center;">
        <div
            style="background:#fff; padding:2rem 2.5rem; border-radius:10px; box-shadow:0 2px 16px rgba(0,0,0,0.15); min-width:260px; text-align:center;">
            <div id="customConfirmMessage" style="font-size:1.1rem; margin-bottom:1.5rem;"></div>
            <button id="customConfirmYes"
                style="padding:0.5rem 1.5rem; background:#007bff; color:#fff; border:none; border-radius:5px; font-size:1rem; cursor:pointer; margin-right:1rem;">Yes</button>
            <button onclick="closeCustomConfirm()"
                style="padding:0.5rem 1.5rem; background:#ccc; color:#333; border:none; border-radius:5px; font-size:1rem; cursor:pointer;">No</button>
        </div>
    </div>
    <script>
        function showCustomConfirm(msg, onYes) {
            document.getElementById('customConfirmMessage').innerText = msg;
            document.getElementById('customConfirmModal').style.display = 'flex';
            document.getElementById('customConfirmYes').onclick = function () {
                closeCustomConfirm();
                if (typeof onYes === 'function') onYes();
            };
        }
        function closeCustomConfirm() {
            document.getElementById('customConfirmModal').style.display = 'none';
        }
        // Example usage:
        // showCustomConfirm('Are you sure you want to stop shopping and return to the dashboard?', function() { window.location.href = 'index.php'; });
    </script>
    <script>
        // Override window.confirm to use custom modal and remove 'localhost'
        window.confirm = function (msg) {
            return new Promise(function (resolve) {
                showCustomConfirm(msg.replace(/localhost/gi, ''), function () { resolve(true); });
                document.getElementById('customConfirmYes').onclick = function () {
                    closeCustomConfirm();
                    resolve(true);
                };
                // If user clicks No, just close
                document.querySelector('#customConfirmModal button[onclick]')?.addEventListener('click', function () { resolve(false); });
            });
        };
    </script>

    <footer class="footer">
        <p>&copy; 2025 School Store Dashboard. All rights reserved.</p>
    </footer>
</body>

</html>