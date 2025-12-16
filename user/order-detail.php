<?php
require_once '../config/database.php';
require_once '../config/session.php';

requireUser();

$conn = getDBConnection();
$user_id = getCurrentUserId();
$order_id = $_GET['id'] ?? 0;

// Get order details
$order_query = "SELECT o.*, c.name as category_name, u.full_name as user_name 
                FROM custom_orders o 
                LEFT JOIN categories c ON o.category_id = c.id 
                LEFT JOIN users u ON o.user_id = u.id 
                WHERE o.id = ? AND o.user_id = ?";
$stmt = $conn->prepare($order_query);
$stmt->bind_param("ii", $order_id, $user_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$order) {
    require_once '../config/config.php';
    header('Location: ' . base_url('user/orders.php'));
    exit();
}

// Get order files
$files_query = "SELECT * FROM order_files WHERE order_id = ? ORDER BY created_at DESC";
$stmt = $conn->prepare($files_query);
$stmt->bind_param("i", $order_id);
$stmt->execute();
$files_result = $stmt->get_result();
$stmt->close();

require_once '../config/config.php';
$pageTitle = 'Detail Pesanan';
include '../includes/header.php';
?>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-file-text"></i> Detail Pesanan #<?php echo $order['id']; ?></h5>
                <a href="<?php echo base_url('user/orders.php'); ?>" class="btn btn-sm btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6>Informasi Pesanan</h6>
                        <table class="table table-bordered">
                            <tr>
                                <th width="40%">Judul</th>
                                <td><?php echo htmlspecialchars($order['title']); ?></td>
                            </tr>
                            <tr>
                                <th>Kategori</th>
                                <td><?php echo htmlspecialchars($order['category_name'] ?? '-'); ?></td>
                            </tr>
                            <tr>
                                <th>Budget</th>
                                <td><?php echo $order['budget'] ? 'Rp ' . number_format($order['budget'], 0, ',', '.') : '-'; ?></td>
                            </tr>
                            <tr>
                                <th>Deadline</th>
                                <td><?php echo $order['deadline'] ? date('d/m/Y', strtotime($order['deadline'])) : '-'; ?></td>
                            </tr>
                            <tr>
                                <th>Status</th>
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
                            </tr>
                            <tr>
                                <th>Tanggal Dibuat</th>
                                <td><?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></td>
                            </tr>
                            <tr>
                                <th>Terakhir Diupdate</th>
                                <td><?php echo date('d/m/Y H:i', strtotime($order['updated_at'])); ?></td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6>Deskripsi</h6>
                        <div class="border p-3 rounded">
                            <p><?php echo nl2br(htmlspecialchars($order['description'])); ?></p>
                        </div>
                        
                        <?php if ($order['admin_notes']): ?>
                            <h6 class="mt-4">Catatan Admin</h6>
                            <div class="border p-3 rounded bg-light">
                                <p><?php echo nl2br(htmlspecialchars($order['admin_notes'])); ?></p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-12">
                        <h6>File</h6>
                        <?php if ($files_result->num_rows > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Nama File</th>
                                            <th>Diupload Oleh</th>
                                            <th>Tanggal</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($file = $files_result->fetch_assoc()): ?>
                                            <tr>
                                                <td>
                                                    <i class="bi bi-file-earmark"></i> 
                                                    <?php echo htmlspecialchars($file['file_name']); ?>
                                                </td>
                                                <td><?php echo $file['uploaded_by'] === 'admin' ? 'Admin' : 'Saya'; ?></td>
                                                <td><?php echo date('d/m/Y H:i', strtotime($file['created_at'])); ?></td>
                                                <td>
                                                    <a href="<?php echo upload_url(htmlspecialchars($file['file_path'])); ?>" 
                                                       target="_blank" class="btn btn-sm btn-primary">
                                                        <i class="bi bi-download"></i> Download
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-info">Belum ada file yang diupload.</div>
                        <?php endif; ?>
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

