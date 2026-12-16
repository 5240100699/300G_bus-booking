 <?php
// csrf.php: protects forms against fake submissions (CSRF).
// Include it at the top of every page that has a form which uses method="post".

// The token is kept in the session, so the session must be running
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Returns this visitor's secret token. It is made once, the first time it is needed.
function csrf_token()
{
    if (!isset($_SESSION["csrf_token"])) {
        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["csrf_token"];
}

// Returns the hidden input to put inside every form
function csrf_field()
{
    return '<input type="hidden" name="csrf_token" value="' . csrf_token() . '">';
}

// Call this when a form has been sent. It stops the page if the token is missing or wrong.
function csrf_check()
{
    $sent = "";
    if (isset($_POST["csrf_token"])) {
        $sent = $_POST["csrf_token"];
    }

    // hash_equals compares the two codes in a safe way
    if (!isset($_SESSION["csrf_token"]) || !hash_equals($_SESSION["csrf_token"], $sent)) {
        http_response_code(403);
        exit("Invalid form submission. Please go back, reload the page and try again.");
    }
}