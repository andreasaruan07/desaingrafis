<?php
require_once 'config/database.php';
require_once 'config/session.php';
require_once 'config/config.php';

// Redirect logged in users to user home
if (isLoggedIn() && isUser()) {
    header('Location: ' . base_url('user/home.php'));
    exit();
}

$conn = getDBConnection();

// Get featured portfolios
$portfolios_query = "SELECT p.*, c.name as category_name 
                     FROM portfolios p 
                     LEFT JOIN categories c ON p.category_id = c.id 
                     WHERE p.status = 'active' 
                     ORDER BY p.created_at DESC 
                     LIMIT 6";
$portfolios_result = $conn->query($portfolios_query);

// Get categories
$categories_query = "SELECT * FROM categories ORDER BY name";
$categories_result = $conn->query($categories_query);

require_once 'config/config.php';
$pageTitle = 'Beranda - Desain Grafis Profesional';
include 'includes/header.php';
?>

<div class="hero-section text-center">
    <div class="container">
        <h1 class="display-4 fw-bold mb-3">Jasa Desain Grafis Profesional</h1>
        <p class="lead mb-4">Wujudkan visi kreatif Anda dengan layanan desain grafis berkualitas tinggi yang memukau</p>
        <?php 
        require_once 'config/config.php';
        if (!isLoggedIn()): ?>
            <div class="d-flex justify-content-center gap-3 flex-wrap">
                <a href="<?php echo base_url('register.php'); ?>" class="btn btn-light btn-lg btn-custom">
                    <i class="bi bi-person-plus"></i> Daftar Sekarang
                </a>
                <a href="<?php echo base_url('portfolio.php'); ?>" class="btn btn-outline-light btn-lg btn-custom">
                    <i class="bi bi-images"></i> Lihat Portfolio
                </a>
            </div>
        <?php else: ?>
            <div class="d-flex justify-content-center gap-3 flex-wrap">
                <a href="<?php echo base_url('custom-order.php'); ?>" class="btn btn-light btn-lg btn-custom">
                    <i class="bi bi-cart-plus"></i> Custom Order
                </a>
                <a href="<?php echo base_url('portfolio.php'); ?>" class="btn btn-outline-light btn-lg btn-custom">
                    <i class="bi bi-images"></i> Lihat Portfolio
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Categories Section -->
<div class="row mb-5">
    <div class="col-md-12">
        <div class="d-flex align-items-center mb-4">
            <h2 class="mb-0">
                <i class="bi bi-grid-3x3-gap"></i> Kategori Layanan
            </h2>
        </div>
        <div class="row g-4">
            <?php 
            // Reset pointer untuk loop kedua
            $categories_result->data_seek(0);
            
            // Mapping kategori ke gambar
            $category_images = [
                'Logo Design' => 'logo_design.png',
                'Banner Design' => 'banner_design.png',
                'Social Media Design' => 'social_media.png',
                'Print Design' => 'print_design.png',
                'Web Design' => 'web_design.png'
            ];
            
            while ($category = $categories_result->fetch_assoc()): 
                $image_file = $category_images[$category['name']] ?? 'logo_design.png';
            ?>
                <div class="col-md-4">
                    <a href="<?php echo base_url('portfolio.php?category=' . $category['id']); ?>" class="text-decoration-none">
                        <div class="card h-100 category-card" style="transition: all 0.3s ease; cursor: pointer;">
                            <div class="card-body text-center">
                                <div class="mb-3">
                                    <img src="<?php echo base_url('uploads/categories/' . $image_file); ?>" 
                                         alt="<?php echo htmlspecialchars($category['name']); ?>"
                                         style="width: 120px; height: 120px; object-fit: contain;">
                                </div>
                                <h5 class="card-title text-dark"><?php echo htmlspecialchars($category['name']); ?></h5>
                                <p class="card-text text-muted"><?php echo htmlspecialchars($category['description']); ?></p>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</div>

<!-- Portfolio Section -->
<div class="row">
    <div class="col-md-12">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h2 class="mb-0">
                <i class="bi bi-star-fill"></i> Portfolio Terbaru
            </h2>
        </div>
        <div class="row g-4">
            <?php if ($portfolios_result->num_rows > 0): ?>
                <?php while ($portfolio = $portfolios_result->fetch_assoc()): ?>
                    <div class="col-md-4">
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
                                    <?php echo htmlspecialchars(substr($portfolio['description'], 0, 100)) . '...'; ?>
                                </p>
                                <?php if ($portfolio['price']): ?>
                                    <div class="d-flex align-items-center">
                                        <strong class="text-primary" style="font-size: 1.5rem;">
                                            Rp <?php echo number_format($portfolio['price'], 0, ',', '.'); ?>
                                        </strong>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        <i class="bi bi-info-circle me-2"></i>
                        Belum ada portfolio yang tersedia.
                    </div>
                </div>
            <?php endif; ?>
        </div>
        <div class="text-center mt-5">
            <a href="<?php echo base_url('portfolio.php'); ?>" class="btn btn-primary btn-custom btn-lg">
                Lihat Semua Portfolio <i class="bi bi-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</div>


<?php
$conn->close();
include 'includes/footer.php';
?>

