<?php
// Loaded first by every page.
ini_set('display_errors', '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);
ini_set('session.use_strict_mode', '1');
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax',
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);
session_start();
require_once __DIR__ . '/dbconnection.php';

// Run a prepared statement. All user input goes through $params.
function db($sql, ...$params) {
    global $con;
    $stmt = $con->prepare($sql);
    if ($params) {
        $stmt->bind_param(str_repeat('s', count($params)), ...$params);
    }
    $stmt->execute();
    return $stmt;
}
function db_row($sql, ...$params) {
    return db($sql, ...$params)->get_result()->fetch_assoc();
}
function db_all($sql, ...$params) {
    return db($sql, ...$params)->get_result()->fetch_all(MYSQLI_ASSOC);
}
function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
function post($key) {
    return isset($_POST[$key]) && is_string($_POST[$key]) ? $_POST[$key] : '';
}
function redirect($page) {
    header('Location: ' . $page);
    exit;
}
function csrf_token() {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}
function csrf_field() {
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals(csrf_token(), post('csrf'))) {
    http_response_code(403);
    exit('Your form expired. Go back, refresh the page and try again.');
}
function require_login() {
    if (empty($_SESSION['detsuid'])) {
        redirect('logout.php');
    }
}
function valid_date($d) {
    $x = DateTime::createFromFormat('!Y-m-d', $d);
    return $x && $x->format('Y-m-d') === $d;
}
function valid_text($s, $max) {
    return preg_match('/^.{1,' . (int) $max . '}$/u', $s) === 1;
}
function valid_mobile($m) {
    return preg_match('/^\+?[0-9]{10,14}$/', $m) === 1;
}
function valid_new_password($p) {
    return strlen($p) >= 8 && strlen($p) <= 72;
}
