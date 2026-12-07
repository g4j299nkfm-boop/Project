<?php
// Small shared helpers. Functions and sessions are extra to the supplied slides.
function h($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}
function money_egp($amount) {
    return "EGP " . number_format($amount, 2);
}
function cart_item_count() {
    if (session_status() != PHP_SESSION_ACTIVE) { session_start(); }
    $total = 0;
    if (isset($_SESSION["velor_cart"])) {
        foreach ($_SESSION["velor_cart"] as $quantity) {
            $total = $total + (int) $quantity;
        }
    }
    return $total;
}
function set_flash_message($message) {
    if (session_status() != PHP_SESSION_ACTIVE) { session_start(); }
    $_SESSION["cart_message"] = $message;
}
function get_flash_message() {
    if (session_status() != PHP_SESSION_ACTIVE) { session_start(); }
    $message = null;
    if (isset($_SESSION["cart_message"])) {
        $message = $_SESSION["cart_message"];
        unset($_SESSION["cart_message"]);
    }
    return $message;
}
