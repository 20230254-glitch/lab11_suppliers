<?php
require 'init.php';
require 'layout/header.php';

$data = ['supplier_name'=>'','tax_code'=>'','contact_name'=>'','phone'=>'','address'=>'','status'=>'1'];
$errors = [];

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $data = array_merge($data,$_POST);

    if (strlen(trim($data['supplier_name']))<3 || strlen($data['supplier_name'])>120)
        $errors['supplier_name']='Tên 3–120 ký tự';

    if ($data['tax_code']!='') {
        $st=$pdo->prepare("SELECT COUNT(*) FROM suppliers WHERE tax_code=?");
        $st->execute([$data['tax_code']]);
        if ($st->fetchColumn()>0) $errors['tax_code']='Mã số thuế đã tồn tại';
    }

    if ($data['phone']!='' && (!ctype_digit($data['phone']) || strlen($data['phone'])<9 || strlen($data['phone'])>12))
        $errors['phone']='SĐT 9–12 chữ số';

    if (!in_array($data['status'],['0','1'],true))
        $errors['status']='Status không hợp lệ';

    if (!$errors) {
        $sql="INSERT INTO suppliers
        (supplier_name,tax_code,contact_name,phone,address,status,created_at)
        VALUES (?,?,?,?,?,?,NOW())";

        $pdo->prepare($sql)->execute([
            $data['supplier_name'],$data['tax_code'],$data['contact_name'],
            $data['phone'],$data['address'],$data['status']
        ]);

        set_flash('Thêm nhà cung cấp thành công');
        header('Location: index.php'); exit;
    }
}
?>

<h1>➕ Thêm Nhà Cung Cấp Mới</h1>

<form method="post" style="max-width:600px;">
    <label>📝 Tên Nhà Cung Cấp *</label>
    <input type="text" name="supplier_name" 
           value="<?= e($data['supplier_name']) ?>" 
           placeholder="Nhập tên nhà cung cấp (3-120 ký tự)" required>
    <?php if (!empty($errors['supplier_name'])): ?>
        <div class="error">❌ <?= $errors['supplier_name'] ?></div>
    <?php endif; ?>

    <label>🏛️ Mã Số Thuế</label>
    <input type="text" name="tax_code" 
           value="<?= e($data['tax_code']) ?>" 
           placeholder="Mã số thuế doanh nghiệp (tùy chọn)">
    <?php if (!empty($errors['tax_code'])): ?>
        <div class="error">❌ <?= $errors['tax_code'] ?></div>
    <?php endif; ?>

    <label>👤 Người Liên Hệ</label>
    <input type="text" name="contact_name" 
           value="<?= e($data['contact_name']) ?>" 
           placeholder="Tên người liên hệ (tùy chọn)">

    <label>☎️ Điện Thoại</label>
    <input type="tel" name="phone" 
           value="<?= e($data['phone']) ?>" 
           placeholder="Số điện thoại (9-12 chữ số)">
    <?php if (!empty($errors['phone'])): ?>
        <div class="error">❌ <?= $errors['phone'] ?></div>
    <?php endif; ?>

    <label>📍 Địa Chỉ</label>
    <textarea name="address" 
              placeholder="Địa chỉ đầy đủ của nhà cung cấp"><?= e($data['address']) ?></textarea>

    <label>🔔 Trạng Thái</label>
    <select name="status">
        <option value="1" <?= $data['status'] == '1' ? 'selected' : '' ?>>✓ Hoạt Động</option>
        <option value="0" <?= $data['status'] == '0' ? 'selected' : '' ?>>✗ Vô Hiệu Hóa</option>
    </select>

    <div style="display:flex; gap:10px; margin-top:24px; flex-wrap:wrap;">
        <button type="submit" class="btn btn-add">💾 Lưu</button>
        <a href="index.php" class="btn" style="background:#6b7280;">↩️ Quay Lại</a>
    </div>
</form>

<?php require 'layout/footer.php'; ?>
