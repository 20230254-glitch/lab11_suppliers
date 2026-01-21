<?php
require 'init.php';

$id = $_GET['id'] ?? 0;

/* ===== LẤY DỮ LIỆU CŨ ===== */
$stmt = $pdo->prepare("SELECT * FROM suppliers WHERE id = ?");
$stmt->execute([$id]);
$supplier = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$supplier) {
    set_flash('Nhà cung cấp không tồn tại', 'error');
    header('Location: index.php');
    exit;
}

/* ===== XỬ LÝ UPDATE ===== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $supplier_name = trim($_POST['supplier_name']);
    $tax_code      = trim($_POST['tax_code']);
    $contact_name  = trim($_POST['contact_name']);
    $phone         = trim($_POST['phone']);
    $address       = trim($_POST['address']);
    $status        = $_POST['status'] ?? 0;

    // validate
    if (strlen($supplier_name) < 3 || strlen($supplier_name) > 120) {
        set_flash('Tên nhà cung cấp phải 3–120 ký tự', 'error');
    } elseif ($phone && !preg_match('/^\d{9,12}$/', $phone)) {
        set_flash('Số điện thoại phải 9–12 chữ số', 'error');
    } else {
        // check unique tax_code (trừ chính nó)
        if ($tax_code) {
            $check = $pdo->prepare(
                "SELECT COUNT(*) FROM suppliers WHERE tax_code = ? AND id != ?"
            );
            $check->execute([$tax_code, $id]);
            if ($check->fetchColumn() > 0) {
                set_flash('Mã số thuế đã tồn tại', 'error');
            } else {
                // update
                $sql = "UPDATE suppliers SET
                            supplier_name = ?,
                            tax_code = ?,
                            contact_name = ?,
                            phone = ?,
                            address = ?,
                            status = ?,
                            updated_at = NOW()
                        WHERE id = ?";

                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    $supplier_name,
                    $tax_code,
                    $contact_name,
                    $phone,
                    $address,
                    $status,
                    $id
                ]);

                set_flash('✓ Cập nhật nhà cung cấp thành công');
                header('Location: index.php');
                exit;
            }
        } else {
            // update (không có tax_code)
            $sql = "UPDATE suppliers SET
                        supplier_name = ?,
                        tax_code = ?,
                        contact_name = ?,
                        phone = ?,
                        address = ?,
                        status = ?,
                        updated_at = NOW()
                    WHERE id = ?";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $supplier_name,
                $tax_code,
                $contact_name,
                $phone,
                $address,
                $status,
                $id
            ]);

            set_flash('✓ Cập nhật nhà cung cấp thành công');
            header('Location: index.php');
            exit;
        }
    }
}
?>

<?php require 'layout/header.php'; ?>

<h1>✏️ Chỉnh Sửa Nhà Cung Cấp</h1>

<form method="post" style="max-width:600px;">
    <label>📝 Tên Nhà Cung Cấp *</label>
    <input type="text" name="supplier_name" 
           value="<?= e($supplier['supplier_name']) ?>" 
           placeholder="Nhập tên nhà cung cấp (3-120 ký tự)" required>

    <label>🏛️ Mã Số Thuế</label>
    <input type="text" name="tax_code" 
           value="<?= e($supplier['tax_code']) ?>" 
           placeholder="Mã số thuế doanh nghiệp">

    <label>👤 Người Liên Hệ</label>
    <input type="text" name="contact_name" 
           value="<?= e($supplier['contact_name']) ?>" 
           placeholder="Tên người liên hệ">

    <label>☎️ Điện Thoại</label>
    <input type="tel" name="phone" 
           value="<?= e($supplier['phone']) ?>" 
           placeholder="Số điện thoại (9-12 chữ số)">

    <label>📍 Địa Chỉ</label>
    <textarea name="address" 
              placeholder="Địa chỉ đầy đủ"><?= e($supplier['address']) ?></textarea>

    <label>🔔 Trạng Thái</label>
    <select name="status">
        <option value="1" <?= $supplier['status'] == 1 ? 'selected' : '' ?>>✓ Hoạt Động</option>
        <option value="0" <?= $supplier['status'] == 0 ? 'selected' : '' ?>>✗ Vô Hiệu Hóa</option>
    </select>

    <div style="display:flex; gap:10px; margin-top:24px; flex-wrap:wrap;">
        <button type="submit" class="btn btn-add">💾 Lưu Thay Đổi</button>
        <a href="index.php" class="btn" style="background:#6b7280;">↩️ Quay Lại</a>
    </div>
</form>

<?php require 'layout/footer.php'; ?>
