<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/response.php";

function requireLogin() {
    if (!isset($_SESSION["user_id"])) {
        http_response_code(401);
        response(false, "Bejelentkezés szükséges!");
    }
}

function requireAdmin() {
    requireLogin();

    if (($_SESSION["szerepkor"] ?? "") !== "admin") {
        http_response_code(403);
        response(false, "Nincs jogosultságod!");
    }
}

?>
