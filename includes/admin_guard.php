<?php
// admin_guard.php: only administrators and operators may pass.
// Include this at the very top of every page inside the admin folder.

session_start();

// Not logged in? Go to the login page.
if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit;
}

// Logged in, but a passenger? Refuse.
if ($_SESSION["role"] != "administrator" && $_SESSION["role"] != "operator") {
    http_response_code(403);
    echo "<p>Access denied. This area is for administrators and operators. ";
    echo "<a href='../index.php'>Back to the home page</a></p>";
    exit;
}

$is_admin = ($_SESSION["role"] == "administrator");

// Administrators see everything (scope 0).
// Operators only see their own buses (scope = their user id).
$scope_id = $is_admin ? 0 : $_SESSION["user_id"];
?>