<?php
// Load config for base_url function
if (!function_exists('base_url')) {
    require_once __DIR__ . '/../config/config.php';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle : 'Desain Grafis - Jasa Desain Profesional'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?php echo asset_url('css/style.css'); ?>">
    <link rel="stylesheet" href="<?php echo asset_url('css/chatbot.css'); ?>">
    <script>
        // Inject API URL for chatbot
        const CHAT_API_URL = '<?php echo base_url('api/chat.php'); ?>';
    </script>
    <script src="<?php echo asset_url('js/chatbot.js'); ?>" defer></script>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="<?php echo (isLoggedIn() && isUser()) ? base_url('user/home.php') : base_url('index.php'); ?>">
                <i class="bi bi-palette me-2" style="font-size: 1.75rem;"></i>
                <span>Desain Grafis</span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto ms-lg-4">
                    <li class="nav-item">
                        <?php if (isLoggedIn() && isUser()): ?>
                            <a class="nav-link" href="<?php echo base_url('user/home.php'); ?>">
                                <i class="bi bi-house-door me-1"></i> Beranda
                            </a>
                        <?php else: ?>
                            <a class="nav-link" href="<?php echo base_url('index.php'); ?>">
                                <i class="bi bi-house-door me-1"></i> Beranda
                            </a>
                        <?php endif; ?>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo base_url('portfolio.php'); ?>">
                            <i class="bi bi-images me-1"></i> Portfolio
                        </a>
                    </li>
                    <?php if (isLoggedIn() && isUser()): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo base_url('user/orders.php'); ?>">
                                <i class="bi bi-bag-check me-1"></i> Pesanan Saya
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo base_url('custom-order.php'); ?>">
                                <i class="bi bi-cart-plus me-1"></i> Custom Order
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
                <ul class="navbar-nav">
                    <?php if (isLoggedIn()): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle me-2" style="font-size: 1.5rem;"></i>
                                <span><?php echo htmlspecialchars($_SESSION['full_name'] ?? $_SESSION['username'] ?? 'User'); ?></span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0" style="border-radius: 1rem; backdrop-filter: blur(10px);">
                                <?php if (isAdmin()): ?>
                                    <li>
                                        <a class="dropdown-item rounded" href="<?php echo base_url('admin/index.php'); ?>">
                                            <i class="bi bi-speedometer2 me-2"></i> Admin Dashboard
                                        </a>
                                    </li>
                                <?php else: ?>
                                    <li>
                                        <a class="dropdown-item rounded" href="<?php echo base_url('user/dashboard.php'); ?>">
                                            <i class="bi bi-speedometer2 me-2"></i> Dashboard
                                        </a>
                                    </li>
                                <?php endif; ?>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item rounded text-danger" href="<?php echo base_url('logout.php'); ?>">
                                        <i class="bi bi-box-arrow-right me-2"></i> Logout
                                    </a>
                                </li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo base_url('login.php'); ?>">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Login
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link btn btn-light btn-sm ms-2 px-3" href="<?php echo base_url('register.php'); ?>" style="border-radius: 50px; font-weight: 600;">
                                <i class="bi bi-person-plus me-1"></i> Daftar
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    <main class="container my-4">


