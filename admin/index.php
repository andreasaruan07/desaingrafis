<?php
require_once '../config/database.php';
require_once '../config/session.php';

requireAdmin();

$conn = getDBConnection();

// Get statistics
$stats_query = "SELECT 
    (SELECT COUNT(*) FROM users WHERE role = 'user') as total_users,
    (SELECT COUNT(*) FROM custom_orders) as total_orders,
    (SELECT COUNT(*) FROM custom_orders WHERE status = 'pending') as pending_orders,
    (SELECT COUNT(*) FROM custom_orders WHERE status = 'in_progress') as in_progress_orders,
    (SELECT COUNT(*) FROM custom_orders WHERE status = 'completed') as completed_orders,
    (SELECT COUNT(*) FROM portfolios) as total_portfolios";
$stats = $conn->query($stats_query)->fetch_assoc();

// Get recent orders
$recent_orders_query = "SELECT o.*, u.full_name as user_name, c.name as category_name 
                        FROM custom_orders o 
                        LEFT JOIN users u ON o.user_id = u.id 
                        LEFT JOIN categories c ON o.category_id = c.id 
                        ORDER BY o.created_at DESC 
                        LIMIT 10";
$recent_orders = $conn->query($recent_orders_query);

require_once '../config/config.php';
$pageTitle = 'Admin Dashboard';
include '../includes/header.php';
?>

<div class="row mb-4">
    <div class="col-md-12">
        <h2 class="mb-4"><i class="bi bi-speedometer2"></i> Admin Dashboard</h2>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="stats-card">
            <h3><?php echo $stats['total_users']; ?></h3>
            <p>Total Users</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
            <h3><?php echo $stats['total_orders']; ?></h3>
            <p>Total Pesanan</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
            <h3><?php echo $stats['pending_orders']; ?></h3>
            <p>Pending</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
            <h3><?php echo $stats['total_portfolios']; ?></h3>
            <p>Portfolio</p>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-list-ul"></i> Pesanan Terbaru</h5>
            </div>
            <div class="card-body">
                <?php if ($recent_orders->num_rows > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>User</th>
                                    <th>Judul</th>
                                    <th>Kategori</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($order = $recent_orders->fetch_assoc()): ?>
                                    <tr>
                                        <td>#<?php echo $order['id']; ?></td>
                                        <td><?php echo htmlspecialchars($order['user_name']); ?></td>
                                        <td><?php echo htmlspecialchars($order['title']); ?></td>
                                        <td><?php echo htmlspecialchars($order['category_name'] ?? '-'); ?></td>
                                        <td>
                                            <span class="status-badge status-<?php echo $order['status']; ?>">
                                                <?php 
                                                $status_labels = [
                                                    'pending' => 'Pending',
                                                    'in_progress' => 'Dalam Proses',
                                                    'completed' => 'Selesai',
                                                    'cancelled' => 'Dibatalkan'
                                                ];
                                                echo $status_labels[$order['status']] ?? $order['status'];
                                                ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></td>
                                        <td>
                                            <a href="<?php echo base_url('admin/order-detail.php?id=' . $order['id']); ?>" class="btn btn-sm btn-info">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info">Belum ada pesanan.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-grid"></i> Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <a href="<?php echo base_url('admin/orders.php'); ?>" class="btn btn-primary w-100">
                            <i class="bi bi-list-ul"></i> Kelola Pesanan
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="<?php echo base_url('admin/portfolios.php'); ?>" class="btn btn-success w-100">
                            <i class="bi bi-images"></i> Kelola Portfolio
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="<?php echo base_url('admin/categories.php'); ?>" class="btn btn-info w-100">
                            <i class="bi bi-tags"></i> Kelola Kategori
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="<?php echo base_url('admin/users.php'); ?>" class="btn btn-warning w-100">
                            <i class="bi bi-people"></i> Kelola Users
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$conn->close();
include '../includes/footer.php';
?>

