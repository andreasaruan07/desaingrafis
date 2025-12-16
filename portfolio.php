<?php
require_once 'config/database.php';
require_once 'config/session.php';

$conn = getDBConnection();

// Get filter parameters
$category_id = $_GET['category'] ?? '';
$search = $_GET['search'] ?? '';

// Build query
$query = "SELECT p.*, c.name as category_name 
          FROM portfolios p 
          LEFT JOIN categories c ON p.category_id = c.id 
          WHERE p.status = 'active'";

$params = [];
$types = '';

if (!empty($category_id)) {
    $query .= " AND p.category_id = ?";
    $params[] = $category_id;
    $types .= 'i';
}

if (!empty($search)) {
    $query .= " AND (p.title LIKE ? OR p.description LIKE ?)";
    $search_param = "%$search%";
    $params[] = $search_param;
    $params[] = $search_param;
    $types .= 'ss';
}

$query .= " ORDER BY p.created_at DESC";

$stmt = $conn->prepare($query);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$portfolios_result = $stmt->get_result();

// Get categories for filter
$categories_query = "SELECT * FROM categories ORDER BY name";
$categories_result = $conn->query($categories_query);

require_once 'config/config.php';
$pageTitle = 'Portfolio';
include 'includes/header.php';
?>

<div class="row mb-4">
    <div class="col-md-12">
        <h2 class="mb-4"><i class="bi bi-images"></i> Portfolio</h2>
        
        <form method="GET" action="" class="row g-3 mb-4">
            <div class="col-md-4">
                <input type="text" class="form-control" name="search" placeholder="Cari portfolio..." value="<?php echo htmlspecialchars($search); ?>">
            </div>
            <div class="col-md-3">
                <select class="form-select" name="category">
                    <option value="">Semua Kategori</option>
                    <?php while ($cat = $categories_result->fetch_assoc()): ?>
                        <option value="<?php echo $cat['id']; ?>" <?php echo $category_id == $cat['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat['name']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search"></i> Cari
                </button>
            </div>
            <div class="col-md-2">
                <a href="<?php echo base_url('portfolio.php'); ?>" class="btn btn-secondary w-100">
                    <i class="bi bi-arrow-clockwise"></i> Reset
                </a>
            </div>
        </form>
        
        <div class="row">
            <?php if ($portfolios_result->num_rows > 0): ?>
                <?php while ($portfolio = $portfolios_result->fetch_assoc()): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card portfolio-card h-100" style="cursor: pointer;" onclick="window.location.href='<?php echo base_url('product-detail.php?id=' . $portfolio['id']); ?>'">
                            <?php if ($portfolio['image']): ?>
                                <div class="position-relative overflow-hidden" style="height: 250px;">
                                    <img src="<?php echo upload_url(htmlspecialchars($portfolio['image'])); ?>" 
                                         class="card-img-top w-100 h-100" 
                                         alt="<?php echo htmlspecialchars($portfolio['title']); ?>"
                                         style="object-fit: cover;">
                                </div>
                            <?php else: ?>
                                <div class="card-img-top d-flex align-items-center justify-content-center" 
                                     style="height: 250px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                    <i class="bi bi-image text-white" style="font-size: 4rem; opacity: 0.7;"></i>
                                </div>
                            <?php endif; ?>
                            <div class="card-body">
                                <h5 class="card-title mb-3"><?php echo htmlspecialchars($portfolio['title']); ?></h5>
                                <p class="card-text mb-3">
                                    <span class="text-muted">
                                        <i class="bi bi-tag-fill"></i> <?php echo htmlspecialchars($portfolio['category_name'] ?? 'Uncategorized'); ?>
                                    </span>
                                </p>
                                <p class="card-text text-muted mb-3">
                                    <?php echo htmlspecialchars(substr($portfolio['description'], 0, 60)) . '...'; ?>
                                </p>
                                <?php if ($portfolio['price']): ?>
                                    <div class="d-flex align-items-center mb-3">
                                        <strong class="text-primary" style="font-size: 1.5rem;">
                                            Rp <?php echo number_format($portfolio['price'], 0, ',', '.'); ?>
                                        </strong>
                                    </div>
                                <?php endif; ?>
                                <?php 
                                require_once 'config/config.php';
                                if (isLoggedIn()): ?>
                                    <a href="<?php echo base_url('custom-order.php?portfolio_id=' . $portfolio['id']); ?>" 
                                       class="btn btn-sm btn-primary w-100"
                                       onclick="event.stopPropagation();">
                                        <i class="bi bi-cart-plus"></i> Order Custom
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-info">Tidak ada portfolio yang ditemukan.</div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
$stmt->close();
$conn->close();
include 'includes/footer.php';
?>

