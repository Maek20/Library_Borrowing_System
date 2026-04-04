<?php
session_start();

define('BASE_PATH', dirname(__DIR__) . '/');
define('BASE_URL',  '/library/');

require_once BASE_PATH . 'init/db.init.php';
require_once BASE_PATH . 'init/func/auth.func.init.php';
require_once BASE_PATH . 'init/func/book.func.init.php';
require_once BASE_PATH . 'init/func/student.func.init.php';
require_once BASE_PATH . 'init/func/borrow.func.init.php';

// ── Routing helpers ──────────────────────────────────────────
function redirect(string $path): void {
    header('Location: ' . BASE_URL . ltrim($path, '/'));
    exit;
}
function isAdmin(): bool   { return !empty($_SESSION['admin_id']); }
function isStudent(): bool { return !empty($_SESSION['student_id']); }
function requireAdmin(): void   { if (!isAdmin())   redirect('login.php?role=admin'); }
function requireStudent(): void { if (!isStudent()) redirect('login.php'); }

// ── Flash messages ───────────────────────────────────────────
function flash(string $key, string $msg = ''): string {
    if ($msg) { $_SESSION['flash'][$key] = $msg; return ''; }
    $v = $_SESSION['flash'][$key] ?? '';
    unset($_SESSION['flash'][$key]);
    return $v;
}

// ── Output helpers ───────────────────────────────────────────
function e(mixed $v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function old(string $f, string $d = ''): string { return e($_POST[$f] ?? $d); }

// ── CSRF ─────────────────────────────────────────────────────
function csrf(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}
function verifyCsrf(): bool {
    return isset($_POST['csrf'], $_SESSION['csrf'])
        && hash_equals($_SESSION['csrf'], $_POST['csrf']);
}

// MySQLi helper — fetch all rows as objects
function dbFetchAll(mysqli $db, string $sql): array {
    return $db->query($sql)->fetch_all(MYSQLI_ASSOC);
}

// MySQLi helper — fetch single row as object
function dbFetchOne(mysqli $db, string $sql): ?object {
    $row = $db->query($sql)->fetch_object();
    return $row ?: null;
}

// ── Alert renderer ───────────────────────────────────────────
function alert(string $type, string $msg): string {
    $icons = ['success'=>'check-circle-fill','danger'=>'exclamation-triangle-fill','warning'=>'exclamation-circle-fill','info'=>'info-circle-fill'];
    $icon  = $icons[$type] ?? 'info-circle-fill';
    return '<div class="alert alert-' . $type . ' alert-dismissible d-flex align-items-center gap-2 fade show" role="alert">
        <i class="bi bi-' . $icon . '"></i><span>' . $msg . '</span>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
    </div>';
}
