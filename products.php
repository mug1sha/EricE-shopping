<?php
$page_title = 'Products';
include 'includes/header.php';

// Initialize search parameters
$search = sanitize($_GET['search'] ?? '');
$category = sanitize($_GET['category'] ?? '');
$location = sanitize($_GET['location'] ?? '');

// Build query
$query = "SELECT p.*, u.fullname as seller_name FROM products p JOIN users u ON p.seller_id = u.id WHERE 1=1";
$params = [];

if (!empty($search)) {
    $query .= " AND (p.product_name LIKE ? OR p.description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if (!empty($category)) {
    $query .= " AND p.category = ?";
    $params[] = $category;
}

if (!empty($location)) {
    $query .= " AND p.location = ?";
    $params[] = $location;
}

$query .= " ORDER BY p.created_at DESC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$products = $stmt->fetchAll();

// Fetch categories for filter
$cat_stmt = $pdo->query("SELECT DISTINCT category FROM products WHERE category IS NOT NULL AND category != ''");
$categories = $cat_stmt->fetchAll(PDO::FETCH_COLUMN);

// Fetch locations for filter
$loc_stmt = $pdo->query("SELECT DISTINCT location FROM products WHERE location IS NOT NULL AND location != ''");
$locations = $loc_stmt->fetchAll(PDO::FETCH_COLUMN);
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; flex-wrap: wrap; gap: 20px;">
    <h2>Our Products</h2>
    <form action="products.php" method="GET" style="display: flex; gap: 10px; flex-grow: 1; max-width: 600px;">
        <input type="text" name="search" placeholder="Search products..." value="<?php echo $search; ?>" style="flex-grow: 1; padding: 10px; border: 1px solid var(--border-color); border-radius: 4px;">
        <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i></button>
    </form>
</div>

<div style="display: grid; grid-template-columns: 250px 1fr; gap: 30px;">
    <!-- Filters Sidebar -->
    <aside style="background: var(--white); padding: 20px; border-radius: 8px; box-shadow: var(--shadow); height: fit-content;">
        <h3 style="margin-bottom: 20px;">Filters</h3>
        <form action="products.php" method="GET">
            <input type="hidden" name="search" value="<?php echo $search; ?>">
            
            <div class="form-group">
                <label for="category">Category</label>
                <select name="category" id="category" onchange="this.form.submit()">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat; ?>" <?php echo $category == $cat ? 'selected' : ''; ?>><?php echo $cat; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="location">Location</label>
                <select name="location" id="location" onchange="this.form.submit()">
                    <option value="">All Locations</option>
                    <?php foreach ($locations as $loc): ?>
                        <option value="<?php echo $loc; ?>" <?php echo $location == $loc ? 'selected' : ''; ?>><?php echo $loc; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <a href="products.php" style="display: block; text-align: center; margin-top: 10px; color: var(--light-text); font-size: 0.9rem;">Clear Filters</a>
        </form>
    </aside>

    <!-- Product Grid -->
    <div>
        <?php if ($products): ?>
            <div class="product-grid" style="padding: 0;">
                <?php foreach ($products as $product): ?>
                    <div class="product-card">
                        <img src="uploads/products/<?php echo $product['image'] ?? 'default-product.png'; ?>" alt="<?php echo $product['product_name']; ?>" class="product-image">
                        <div class="product-info">
                            <h3><?php echo $product['product_name']; ?></h3>
                            <p style="color: var(--light-text); font-size: 0.9rem;"><?php echo $product['category']; ?> | <?php echo $product['location']; ?></p>
                            <p style="font-weight: bold; font-size: 1.2rem; margin: 10px 0;"><?php echo format_price($product['price']); ?></p>
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <span style="font-size: 0.8rem; color: var(--light-text);">Seller: <?php echo $product['seller_name']; ?></span>
                                <a href="product-details.php?id=<?php echo $product['id']; ?>" class="btn btn-primary btn-sm">Details</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div style="text-align: center; padding: 50px; background: var(--white); border-radius: 8px;">
                <i class="fas fa-search" style="font-size: 3rem; color: var(--border-color); margin-bottom: 20px;"></i>
                <p>No products found matching your criteria.</p>
                <a href="products.php" class="btn btn-primary" style="margin-top: 20px;">Show All Products</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
