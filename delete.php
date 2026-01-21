<?php
require 'init.php';

$id = $_GET['id'] ?? 0;

if (!$id) {
    set_flash('ID không hợp lệ', 'error');
    header('Location: index.php');
    exit;
}

$pdo->prepare("DELETE FROM suppliers WHERE id=?")->execute([$id]);
set_flash('✓ Xóa nhà cung cấp thành công');
header('Location: index.php');
exit;
