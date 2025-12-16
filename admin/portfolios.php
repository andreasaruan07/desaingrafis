<?php
require_once '../config/database.php';
require_once '../config/session.php';
require_once '../config/config.php';

requireAdmin();

$conn = getDBConnection();
$message = '';
$message_type = '';

// Handle delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $delete_id = (int)$_GET['delete'];
    // Get portfolio image path before deleting
    $stmt = $conn->prepare("SELECT image FROM portfolios WHERE id = ?");
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $portfolio = $result->fetch_assoc();
    $stmt->close();
    
    // Delete portfolio
    $stmt = $conn->prepare("DELETE FROM portfolios WHERE id = ?");
    $stmt->bind_param("i", $delete_id);
    if ($stmt->execute()) {
        // Delete image file if exists
        if ($portfolio && $portfolio['image'] && file_exists(__DIR__ . '/../uploads/' . $portfolio['image'])) {
            unlink(__DIR__ . '/../uploads/' . $portfolio['image']);
        }
        $message = 'Portfolio berhasil dihapus!';
        $message_type = 'success';
    } else {
        $message = 'Gagal menghapus portfolio!';
        $message_type = 'danger';
    }
    $stmt->close();
}

// Get all portfolios
$portfolios_query = "SELECT p.*, c.name as category_name 
                     FROM portfolios p 
                     LEFT JOIN categories c ON p.category_id = c.id 
                     ORDER BY p.created_at DESC";
$portfolios_result = $conn->query($portfolios_query);

$pageTitle = 'Kelola Portfolio';
include '../includes/header.php';
?>

<div class="row mb-4">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center">
            <h2><i class="bi bi-images"></i> Kelola Portfolio</h2>
            <a href="<?php echo base_url('admin/portfolio-add.php'); ?>" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Tambah Portfolio
            </a>
        </div>
    </div>
</div>

<?php if ($message): ?>
    <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show">
        <?php echo htmlspecialchars($message); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <?php if ($portfolios_result->num_rows > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Gambar</th>
                                    <th>Judul</th>
                                    <th>Kategori</th>
                                    <th>Harga</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($portfolio = $portfolios_result->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo $portfolio['id']; ?></td>
                                        <td>
                                            <?php if ($portfolio['image']): ?>
                                                <img src="<?php echo upload_url(htmlspecialchars($portfolio['image'])); ?>" 
                                                     alt="<?php echo htmlspecialchars($portfolio['title']); ?>" 
                                                     style="width: 60px; height: 60px; object-fit: cover; border-radius: 4px;">
                                            <?php else: ?>
                                                <div style="width: 60px; height: 60px; background: #dee2e6; border-radius: 4px; display: flex; align-items: center; justify-content: center;">
                                                    <i class="bi bi-image text-muted"></i>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($portfolio['title']); ?></td>
                                        <td><?php echo htmlspecialchars($portfolio['category_name'] ?? '-'); ?></td>
                                        <td><?php echo $portfolio['price'] ? 'Rp ' . number_format($portfolio['price'], 0, ',', '.') : '-'; ?></td>
                                        <td>
                                            <span class="badge bg-<?php echo $portfolio['status'] === 'active' ? 'success' : 'secondary'; ?>">
                                                <?php echo ucfirst($portfolio['status']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('d/m/Y', strtotime($portfolio['created_at'])); ?></td>
                                        <td>
                                            <a href="<?php echo base_url('admin/portfolio-edit.php?id=' . $portfolio['id']); ?>" 
                                               class="btn btn-sm btn-warning">
                                                <i class="bi bi-pencil"></i> Edit
                                            </a>
                                            <a href="<?php echo base_url('admin/portfolios.php?delete=' . $portfolio['id']); ?>" 
                                               class="btn btn-sm btn-danger"
                                               onclick="return confirm('Yakin ingin menghapus portfolio ini?');">
                                                <i class="bi bi-trash"></i> Hapus
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info">Belum ada portfolio.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php
$conn->close();
include '../includes/footer.php';
?>


