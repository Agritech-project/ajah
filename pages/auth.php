<?php
/**
 * auth.php
 * -----------------------------------------------------------------
 * Shared by every dashboard. Include this at the very top of each
 * dashboard file (before any HTML output) and call requireLogin().
 *
 *   <?php require_once "auth.php"; requireLogin(["farmer"]); ?>
 *   <!DOCTYPE html> ...
 * -----------------------------------------------------------------
 */

session_start();
require_once __DIR__ . "config.php";

// one place that maps a role to its dashboard file
const ROLE_DASHBOARDS = [
    "farmer" => "farm2.php",
    "buyer"  => "buyer_dashboard.php",
    "admin"  => "admin-dashboard.php",
    "expert" => "experts.php",
];

function dashboardUrlForRole(string $role): string {
    return ROLE_DASHBOARDS[$role] ?? "login.php";
}

/**
 * Call at the top of any protected page.
 * - No session at all           -> send to login
 * - Logged in but wrong role    -> send to THEIR correct dashboard
 *   (so a buyer who lands on admin-dashboard.php doesn't see it,
 *   they're bounced straight to buyer_dashboard.php instead)
 *
 * @param string[] $allowedRoles Roles permitted on this page. Empty = any logged-in user.
 */
function requireLogin(array $allowedRoles = []): void {
    if (!isset($_SESSION["user_id"]) || !isset($_SESSION["role"])) {
        header("Location: login.php");
        exit();
    }

    if (!empty($allowedRoles) && !in_array($_SESSION["role"], $allowedRoles, true)) {
        header("Location: " . dashboardUrlForRole($_SESSION["role"]));
        exit();
    }
}

function currentUserId(): int {
    return (int) ($_SESSION["user_id"] ?? 0);
}

function currentUserRole(): string {
    return $_SESSION["role"] ?? "";
}

function currentUserName(): string {
    return $_SESSION["full_name"] ?? "";
}
