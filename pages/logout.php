<?php
/**
 * logout.php
 * Destroys the current session and redirects to the login page.
 * Link to this from anywhere, e.g.: <a href="logout.php">Log out</a>
 */

session_start();

// Clear all session variables.
$_SESSION = [];

// Delete the session cookie itself, if one is being used.
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

// Destroy the session data on the server.
session_destroy();

header('Location: login.php?loggedout=1');
exit;
?>



//14342651154366713452