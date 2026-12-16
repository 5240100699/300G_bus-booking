<?php
session_start();
require_once "includes/db.php";
require_once "includes/csrf.php";
$error = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
        csrf_check();

    $email    = trim($_POST["email"]);
    $password = $_POST["password"];

    // Look for a user with this email
    $stmt = $conn->prepare(
        "SELECT user_id, full_name, password_hash, role FROM users WHERE email = ?"
    );
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user   = $result->fetch_assoc();     // the user's row, or nothing if not found
    $stmt->close();

    // Does the typed password match the scrambled one in the database?
    if ($user && password_verify($password, $user["password_hash"])) {

        // Start a fresh session id (a security habit after logging in)
        session_regenerate_id(true);

        // Remember who this is. The menu and other pages read these values.
        $_SESSION["user_id"]   = $user["user_id"];
        $_SESSION["full_name"] = $user["full_name"];
        $_SESSION["role"]      = $user["role"];

        // Admins and operators go to the admin area, passengers to the home page
        if ($user["role"] == "administrator" || $user["role"] == "operator") {
            header("Location: admin/index.php");
        } else {
            header("Location: index.php");
        }
        exit;
    }

    // Same message for "no such email" and "wrong password" on purpose,
    // so nobody can use this page to find out which emails are registered.
    $error = "Email or password is incorrect.";
}

$page_title = "Log in";
require "includes/header.php";
?>

<div class="form-narrow">
    <h1>Log in</h1>

    <?php if (isset($_GET["registered"])) { ?>
        <div class="alert alert-success">Account created. You can log in now.</div>
    <?php } ?>

    <?php if ($error != "") { ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
    <?php } ?>

    <form method="post" class="card">
                <?php echo csrf_field(); ?>
        <div class="form-group">
            <label for="email">Email</label>
            <input class= "option" type="email" id="email" name="email"
                   value="<?php echo htmlspecialchars($email); ?>" required>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input class = "option" type="password" id="password" name="password" required>
        </div>

        <button type="submit" class="btn">Log in</button>
    </form>
    <a class = "trip-back" href="forgot_password.php">Forgot password</a>
    <p>New here? <a class = "trip-back" href="register.php">Create an account</a></p>
</div>

<?php require "includes/footer.php"; ?>