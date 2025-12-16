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
    $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->bind_param("i", $delete_id);
    if ($stmt->execute()) {
        $message = 'Kategori berhasil dihapus!';
        $message_type = 'success';
    } else {
        $message = 'Gagal menghapus kategori! Mungkin masih digunakan oleh portfolio.';
        $message_type = 'danger';
    }
    $stmt->close();
}

// Get all categories
$categories_query = "SELECT * FROM categories ORDER BY name";
$categories_result = $conn->query($categories_query);

$pageTitle = 'Kelola Kategori';
include '../includes/header.php';
?>

<div class="row mb-4">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center">
            <h2><i class="bi bi-tags"></i> Kelola Kategori</h2>
            <a href="<?php echo base_url('admin/category-add.php'); ?>" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Tambah Kategori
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
                <?php if ($categories_result->num_rows > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nama</th>
                                    <th>Deskripsi</th>
                                    <th>Tanggal Dibuat</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($category = $categories_result->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo $category['id']; ?></td>
                                        <td><strong><?php echo htmlspecialchars($category['name']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($category['description'] ?? '-'); ?></td>
                                        <td><?php echo date('d/m/Y H:i', strtotime($category['created_at'])); ?></td>
                                        <td>
                                            <a href="<?php echo base_url('admin/category-edit.php?id=' . $category['id']); ?>" 
                                               class="btn btn-sm btn-warning">
                                                <i class="bi bi-pencil"></i> Edit
                                            </a>
                                            <a href="<?php echo base_url('admin/categories.php?delete=' . $category['id']); ?>" 
                                               class="btn btn-sm btn-danger"
                                               onclick="return confirm('Yakin ingin menghapus kategori ini?');">
                                                <i class="bi bi-trash"></i> Hapus
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info">Belum ada kategori.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php
$conn->close();
include '../includes/footer.php';
?>


