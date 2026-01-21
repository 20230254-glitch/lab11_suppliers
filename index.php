<?php
require 'init.php';
require 'layout/header.php';

$kw = $_GET['keyword'] ?? '';

$sql = "SELECT * FROM suppliers
        WHERE supplier_name LIKE :kw
           OR tax_code LIKE :kw
           OR phone LIKE :kw
        ORDER BY id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute(['kw'=>"%$kw%"]);
$rows = $stmt->fetchAll();
?>

<h1>📋 Danh Sách Nhà Cung Cấp</h1>
<?php show_flash(); ?>

<div class="toolbar">
    <form class="search-box" method="get">
        <input type="text" name="keyword" placeholder="🔍 Tìm theo tên, MST hoặc SĐT..." value="<?= e($kw) ?>">
        <button type="submit">Tìm Kiếm</button>
    </form>
    <a class="btn btn-add" href="create.php">➕ Thêm Mới</a>
</div>

<?php if (empty($rows)): ?>
    <div class="alert error" style="border-left-color: #f59e0b; background: #fef3c7; color: #78350f;">ℹ️ Không tìm thấy nhà cung cấp nào</div>
<?php else: ?>
<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Tên Nhà Cung Cấp</th>
            <th>Mã Số Thuế</th>
            <th>Điện Thoại</th>
            <th>Người Liên Hệ</th>
            <th>Trạng Thái</th>
            <th>Hành Động</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($rows as $r): ?>
        <tr>
            <td><strong><?= $r['id'] ?></strong></td>
            <td><?= e($r['supplier_name']) ?></td>
            <td><?= e($r['tax_code'] ?: '—') ?></td>
            <td><?= e($r['phone'] ?: '—') ?></td>
            <td><?= e($r['contact_name'] ?: '—') ?></td>
            <td>
                <span style="display:inline-block; padding:4px 10px; border-radius:4px; font-size:12px; font-weight:600;
                    <?= $r['status'] ? 'background:#d1fae5; color:#065f46;' : 'background:#fee2e2; color:#7f1d1d;' ?>">
                    <?= $r['status'] ? '✓ Hoạt Động' : '✗ Vô Hiệu' ?>
                </span>
            </td>
            <td>
                <a class="btn btn-edit" href="edit.php?id=<?= $r['id'] ?>" title="Chỉnh sửa">✏️ Sửa</a>
                <a class="btn btn-del" 
                   onclick="return confirm('Bạn chắc chắn muốn xóa?');"
                   href="delete.php?id=<?= $r['id'] ?>" title="Xóa">🗑️ Xóa</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>

<?php require 'layout/footer.php'; ?>
