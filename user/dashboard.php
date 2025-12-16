<?php
require_once '../config/database.php';
require_once '../config/session.php';

requireUser();

$conn = getDBConnection();
$user_id = getCurrentUserId();

// Get user orders stats
$stats_query = "SELECT 
    COUNT(*) as total_orders,
    SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_orders,
    SUM(CASE WHEN status = 'in_progress' THEN 1 ELSE 0 END) as in_progress_orders,
    SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_orders
    FROM custom_orders WHERE user_id = ?";
$stmt = $conn->prepare($stats_query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stats = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Get recent orders
$orders_query = "SELECT o.*, c.name as category_name 
                 FROM custom_orders o 
                 LEFT JOIN categories c ON o.category_id = c.id 
                 WHERE o.user_id = ? 
                 ORDER BY o.created_at DESC 
                 LIMIT 5";
$stmt = $conn->prepare($orders_query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$recent_orders = $stmt->get_result();
$stmt->close();

require_once '../config/config.php';
$pageTitle = 'Dashboard User';
include '../includes/header.php';
?>

<div class="row mb-4">
    <div class="col-md-12">
        <h2 class="mb-4"><i class="bi bi-speedometer2"></i> Dashboard</h2>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="stats-card">
            <h3><?php echo $stats['total_orders'] ?? 0; ?></h3>
            <p>Total Pesanan</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
            <h3><?php echo $stats['pending_orders'] ?? 0; ?></h3>
            <p>Pending</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
            <h3><?php echo $stats['in_progress_orders'] ?? 0; ?></h3>
            <p>Dalam Proses</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
            <h3><?php echo $stats['completed_orders'] ?? 0; ?></h3>
            <p>Selesai</p>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-list-ul"></i> Pesanan Terbaru</h5>
                <a href="<?php echo base_url('user/orders.php'); ?>" class="btn btn-sm btn-primary">Lihat Semua</a>
            </div>
            <div class="card-body">
                <?php if ($recent_orders->num_rows > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Judul</th>
                                    <th>Kategori</th>
                                    <th>Budget</th>
                                    <th>Deadline</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($order = $recent_orders->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($order['title']); ?></td>
                                        <td><?php echo htmlspecialchars($order['category_name'] ?? '-'); ?></td>
                                        <td><?php echo $order['budget'] ? 'Rp ' . number_format($order['budget'], 0, ',', '.') : '-'; ?></td>
                                        <td><?php echo $order['deadline'] ? date('d/m/Y', strtotime($order['deadline'])) : '-'; ?></td>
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
                                        <td><?php echo date('d/m/Y', strtotime($order['created_at'])); ?></td>
                                        <td>
                                            <a href="<?php echo base_url('user/order-detail.php?id=' . $order['id']); ?>" class="btn btn-sm btn-info">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info">Belum ada pesanan. <a href="<?php echo base_url('custom-order.php'); ?>">Buat pesanan sekarang</a></div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-12 text-center">
        <a href="<?php echo base_url('custom-order.php'); ?>" class="btn btn-primary btn-custom">
            <i class="bi bi-cart-plus"></i> Buat Custom Order Baru
        </a>
    </div>
</div>

<?php
$conn->close();
include '../includes/footer.php';
?>

