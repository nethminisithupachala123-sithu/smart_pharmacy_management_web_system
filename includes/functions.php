<?php
if (ob_get_level() === 0) {
    ob_start();
}
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function base_url($path = '') {
    $script = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
    $script = rtrim($script, '/');
    if (preg_match('#/(admin|customer)$#', $script)) {
        $script = dirname($script);
    }
    if ($script === '/' || $script === '\\') {
        $script = '';
    }
    return $script . '/' . ltrim($path, '/');
}

function redirect($path) {
    $url = base_url($path);
    if (!headers_sent()) {
        header('Location: ' . $url);
        exit;
    }
    echo '<script>window.location.href=' . json_encode($url) . ';</script>';
    echo '<noscript><meta http-equiv="refresh" content="0;url=' . e($url) . '"></noscript>';
    exit;
}

function money($amount) {
    return 'Rs. ' . number_format((float)$amount, 2);
}

function is_expired($date) {
    return !empty($date) && strtotime($date) !== false && strtotime($date) < time();
}

function flash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function show_flash() {
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        echo '<div class="alert alert-' . e($flash['type']) . '">' . e($flash['message']) . '</div>';
    }
}

function current_user() {
    return $_SESSION['user'] ?? null;
}

function is_logged_in() {
    return !empty($_SESSION['user']);
}

function require_login() {
    if (!is_logged_in()) {
        redirect('login.php');
    }
}

function require_role($roles) {
    require_login();
    $roles = is_array($roles) ? $roles : [$roles];
    if (!in_array($_SESSION['user']['role'], $roles, true)) {
        redirect('login.php');
    }
}

function icon($name, $class = 'icon') {
    $icons = [
        'dashboard' => '<svg class="'.$class.'" viewBox="0 0 24 24" fill="none"><path d="M4 13h7V4H4v9Zm0 7h7v-5H4v5Zm9 0h7v-9h-7v9Zm0-16v5h7V4h-7Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>',
        'users' => '<svg class="'.$class.'" viewBox="0 0 24 24" fill="none"><path d="M16 11a4 4 0 1 0-8 0m8 0a4 4 0 1 1-8 0m8 0c2.6.7 4 2.2 4 4.5V19H4v-3.5C4 13.2 5.4 11.7 8 11" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>',
        'pill' => '<svg class="'.$class.'" viewBox="0 0 24 24" fill="none"><path d="m10.4 20.2 9.8-9.8a5 5 0 0 0-7.1-7.1L3.3 13.1a5 5 0 1 0 7.1 7.1Z" stroke="currentColor" stroke-width="1.8"/><path d="m8.8 7.6 7.6 7.6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>',
        'truck' => '<svg class="'.$class.'" viewBox="0 0 24 24" fill="none"><path d="M3 6h12v10H3V6Zm12 4h3.5L21 13.2V16h-6v-6Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M7 19a2 2 0 1 0 0-4 2 2 0 0 0 0 4Zm11 0a2 2 0 1 0 0-4 2 2 0 0 0 0 4Z" stroke="currentColor" stroke-width="1.8"/></svg>',
        'cart' => '<svg class="'.$class.'" viewBox="0 0 24 24" fill="none"><path d="M4 5h2l2.2 10.2a2 2 0 0 0 2 1.6h6.9a2 2 0 0 0 1.9-1.4L21 8H7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><path d="M10 21a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3Zm8 0a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3Z" fill="currentColor"/></svg>',
        'report' => '<svg class="'.$class.'" viewBox="0 0 24 24" fill="none"><path d="M5 4h14v16H5V4Z" stroke="currentColor" stroke-width="1.8"/><path d="M8 15v2m4-6v6m4-9v9" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>',
        'logout' => '<svg class="'.$class.'" viewBox="0 0 24 24" fill="none"><path d="M10 5H5v14h5M14 16l4-4-4-4m4 4H9" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>',
        'search' => '<svg class="'.$class.'" viewBox="0 0 24 24" fill="none"><path d="m21 21-4.3-4.3M10.8 18a7.2 7.2 0 1 1 0-14.4 7.2 7.2 0 0 1 0 14.4Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>',
        'alert' => '<svg class="'.$class.'" viewBox="0 0 24 24" fill="none"><path d="M12 4 2.8 20h18.4L12 4Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M12 9v5m0 3h.01" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>',
        'box' => '<svg class="'.$class.'" viewBox="0 0 24 24" fill="none"><path d="m12 3 8 4.5v9L12 21l-8-4.5v-9L12 3Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M4 7.5 12 12l8-4.5M12 12v9" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>',
        'file' => '<svg class="'.$class.'" viewBox="0 0 24 24" fill="none"><path d="M7 3h7l4 4v14H7V3Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M14 3v5h5M9.5 13h5M9.5 17h5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>',
        'user' => '<svg class="'.$class.'" viewBox="0 0 24 24" fill="none"><path d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm7 8a7 7 0 1 0-14 0" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>',
        'menu' => '<svg class="'.$class.'" viewBox="0 0 24 24" fill="none"><path d="M4 7h16M4 12h16M4 17h16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>'
    ];
    return $icons[$name] ?? $icons['box'];
}

function upload_prescription($file) {
    if (empty($file['name']) || $file['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    $allowed = ['jpg','jpeg','png','pdf'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed, true)) {
        return false;
    }
    $dir = __DIR__ . '/../uploads/prescriptions';
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
    $name = 'rx_' . date('YmdHis') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    $target = $dir . '/' . $name;
    if (move_uploaded_file($file['tmp_name'], $target)) {
        return 'uploads/prescriptions/' . $name;
    }
    return false;
}
?>
