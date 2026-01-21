<?php
function e($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

function set_flash($msg, $type='success') {
    $_SESSION['flash'] = ['msg'=>$msg,'type'=>$type];
}

function show_flash() {
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        echo "<div class='alert {$f['type']}'>".e($f['msg'])."</div>";
        unset($_SESSION['flash']);
    }
}
