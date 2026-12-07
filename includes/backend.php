<?php
// Shared connection, simple queries and security helpers.
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../functions.php';
if (session_status() != PHP_SESSION_ACTIVE) { session_start(); }
function need_db() {
    global $conn;
    if (!$conn) { http_response_code(503); exit('Database unavailable. Check db.php.'); }
}
function current_user() {
    global $conn;
    if (!$conn || !isset($_SESSION['user_id'])) { return false; }
    $id = (int) $_SESSION['user_id'];
    $result = mysqli_query($conn, "SELECT id, name, email, role FROM users WHERE id = $id");
    if ($result) { return mysqli_fetch_array($result); }
    return false;
}
function require_user() {
    need_db();
    $user = current_user();
    if (!$user) { header('Location: ../auth/login.php'); exit; }
    return $user;
}
function require_admin() {
    $user = require_user();
    if ($user['role'] != 'admin') { http_response_code(403); exit('Admin access required.'); }
    return $user;
}
// Extra security: escape string inputs before SQL, and use a POST token.
function sql_text($value) {
    global $conn;
    return mysqli_real_escape_string($conn, $value);
}
function post_text($key) {
    if (isset($_POST[$key]) && is_string($_POST[$key])) { return trim($_POST[$key]); }
    return '';
}
function token() {
    if (!isset($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(32)); }
    return $_SESSION['csrf'];
}
function valid_post() {
    return $_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['token']) && is_string($_POST['token']) && hash_equals(token(), $_POST['token']);
}
function token_field() { echo '<input type="hidden" name="token" value="' . h(token()) . '">'; }
function json_reply($ok, $message, $extra = array()) {
    header('Content-Type: application/json; charset=utf-8');
    if (!$ok) { http_response_code(400); }
    echo json_encode(array_merge(array('ok' => $ok, 'message' => $message), $extra)); exit;
}
