<?php
require_once 'config/database.php';
require_once 'config/session.php';
require_once 'config/config.php';

$conn = getDBConnection();

// Get product ID
$product_id = $_GET['id'] ?? null;

if (!$product_id) {
    header('Location: ' . base_url('portfolio.php'));
    exit();
}

// Get product details
$stmt = $conn->prepare("SELECT p.*, c.name as category_name 
                        FROM portfolios p 
                        LEFT JOIN categories c ON p.category_id = c.id 
                        WHERE p.id = ? AND p.status = 'active'");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$product) {
    header('Location: ' . base_url('portfolio.php'));
    exit();
}

$pageTitle = $product['title'];
include 'includes/header.php';
?>

<div class="row">
    <!-- Product Image Section -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-body p-0">
                <?php if ($product['image']): ?>
                    <img src="<?php echo upload_url(htmlspecialchars($product['image'])); ?>" 
                         class="img-fluid w-100" 
                         alt="<?php echo htmlspecialchars($product['title']); ?>"
                         style="border-radius: 1.5rem; max-height: 600px; object-fit: cover;">
                <?php else: ?>
                    <div class="d-flex align-items-center justify-content-center" 
                         style="height: 500px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 1.5rem;">
                        <i class="bi bi-image text-white" style="font-size: 8rem; opacity: 0.7;"></i>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Product Details Section -->
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-body p-4">
                <!-- Category Badge -->
                <div class="mb-3">
                    <span class="badge" style="background: var(--gradient-primary); font-size: 0.9rem; padding: 0.5rem 1rem;">
                        <i class="bi bi-tag-fill"></i> <?php echo htmlspecialchars($product['category_name'] ?? 'Uncategorized'); ?>
                    </span>
                </div>

                <!-- Product Title -->
                <h1 class="mb-3" style="font-size: 2.5rem; font-weight: 700; color: var(--color-dark);">
                    <?php echo htmlspecialchars($product['title']); ?>
                </h1>

                <!-- Price -->
                <?php if ($product['price']): ?>
                    <div class="mb-4">
                        <h2 class="text-primary mb-0" style="font-size: 2.5rem; font-weight: 800;">
                            Rp <?php echo number_format($product['price'], 0, ',', '.'); ?>
                        </h2>
                        <small class="text-muted">Harga dapat disesuaikan dengan kebutuhan</small>
                    </div>
                <?php else: ?>
                    <div class="mb-4">
                        <span class="badge bg-info" style="font-size: 1.1rem; padding: 0.75rem 1.5rem;">
                            <i class="bi bi-calculator"></i> Harga Custom
                        </span>
                        <p class="text-muted mt-2 mb-0">Hubungi kami untuk penawaran harga</p>
                    </div>
                <?php endif; ?>

                <!-- Divider -->
                <hr class="my-4">

                <!-- Description -->
                <div class="mb-4">
                    <h5 class="mb-3" style="font-weight: 600;">
                        <i class="bi bi-file-text"></i> Deskripsi Produk
                    </h5>
                    <p class="text-muted" style="line-height: 1.8; font-size: 1rem;">
                        <?php echo nl2br(htmlspecialchars($product['description'])); ?>
                    </p>
                </div>

                <!-- Features -->
                <div class="mb-4">
                    <h5 class="mb-3" style="font-weight: 600;">
                        <i class="bi bi-check-circle"></i> Yang Anda Dapatkan
                    </h5>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            Desain berkualitas tinggi
                        </li>
                        <li class="mb-2">
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            Revisi hingga puas
                        </li>
                        <li class="mb-2">
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            File sumber (AI/PSD)
                        </li>
                        <li class="mb-2">
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            Konsultasi gratis
                        </li>
                    </ul>
                </div>

                <!-- Action Buttons -->
                <div class="d-grid gap-2">
                    <?php if (isLoggedIn()): ?>
                        <a href="<?php echo base_url('custom-order.php?portfolio_id=' . $product['id']); ?>" 
                           class="btn btn-primary btn-lg btn-custom">
                            <i class="bi bi-cart-plus"></i> Order Sekarang
                        </a>
                        <a href="<?php echo base_url('portfolio.php'); ?>" 
                           class="btn btn-outline-secondary btn-lg">
                            <i class="bi bi-arrow-left"></i> Kembali ke Portfolio
                        </a>
                    <?php else: ?>
                        <a href="<?php echo base_url('login.php'); ?>" 
                           class="btn btn-primary btn-lg btn-custom">
                            <i class="bi bi-box-arrow-in-right"></i> Login untuk Order
                        </a>
                        <a href="<?php echo base_url('register.php'); ?>" 
                           class="btn btn-outline-primary btn-lg">
                            <i class="bi bi-person-plus"></i> Daftar Akun Baru
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Related Products Section -->
<div class="row mt-5">
    <div class="col-12">
        <h3 class="mb-4">
            <i class="bi bi-grid-3x3-gap"></i> Produk Terkait
        </h3>
        <div class="row g-4">
            <?php
            // Get related products from same category
            $related_stmt = $conn->prepare("SELECT p.*, c.name as category_name 
                                           FROM portfolios p 
                                           LEFT JOIN categories c ON p.category_id = c.id 
                                           WHERE p.category_id = ? AND p.id != ? AND p.status = 'active'
                                           ORDER BY RAND()
                                           LIMIT 3");
            $related_stmt->bind_param("ii", $product['category_id'], $product_id);
            $related_stmt->execute();
            $related_result = $related_stmt->get_result();
            
            if ($related_result->num_rows > 0):
                while ($related = $related_result->fetch_assoc()):
            ?>
                <div class="col-md-4">
                    <a href="<?php echo base_url('product-detail.php?id=' . $related['id']); ?>" class="text-decoration-none">
                        <div class="card portfolio-card h-100">
                            <?php if ($related['image']): ?>
                                <div class="position-relative overflow-hidden" style="height: 200px;">
                                    <img src="<?php echo upload_url(htmlspecialchars($related['image'])); ?>" 
                                         class="card-img-top w-100 h-100" 
                                         alt="<?php echo htmlspecialchars($related['title']); ?>"
                                         style="object-fit: cover;">
                                </div>
                            <?php else: ?>
                                <div class="card-img-top d-flex align-items-center justify-content-center" 
                                     style="height: 200px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                    <i class="bi bi-image text-white" style="font-size: 3rem; opacity: 0.7;"></i>
                                </div>
                            <?php endif; ?>
                            <div class="card-body">
                                <h5 class="card-title text-dark"><?php echo htmlspecialchars($related['title']); ?></h5>
                                <p class="card-text">
                                    <span class="text-muted">
                                        <i class="bi bi-tag-fill"></i> <?php echo htmlspecialchars($related['category_name'] ?? 'Uncategorized'); ?>
                                    </span>
                                </p>
                                <?php if ($related['price']): ?>
                                    <strong class="text-primary" style="font-size: 1.3rem;">
                                        Rp <?php echo number_format($related['price'], 0, ',', '.'); ?>
                                    </strong>
                                <?php endif; ?>
                            </div>
                        </div>
                    </a>
                </div>
            <?php 
                endwhile;
            else:
            ?>
                <div class="col-12">
                    <p class="text-muted text-center">Tidak ada produk terkait</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
$related_stmt->close();
$conn->close();
include 'includes/footer.php';
?>
