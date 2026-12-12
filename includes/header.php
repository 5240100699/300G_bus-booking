<?php
    // header.php: the top of every page (menu bar).
    // Each page sets $`page_title first, then includes this file.

    // Start the session so we can remember who is logged in
    if (session_status() == PHP_SESSION_NONE) {
    session_start();
    }

    // The web address of the project folder, used for links and the CSS file
    $base = "/bus-booking/";

    // If a page forgot to set a title, use this one
    //if(!isset($page_title)) { 
    //$page_title = "Online Bus Booking";
    //}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Online Bus Booking </title>
    <link rel="stylesheet" href="<?php echo $base; ?>assets/style.css">
</head>
<body>

<header class="site-header">
<div class="container header-inner">
<a class="logo" href="<?php echo $base; ?>index.php">
    <img src="<?php echo $base; ?>assets/mybus.png" alt="" class="logo-icon">
    Akwaaba Transport Services
</a>

<nav>
    <a  href="<?php echo $base; ?>index.php">Home</a>
    

<?php if (isset($_SESSION["user_id"])){ ?> 
    <!-- Shown only when someone is logged in--> 
    <a href="<?php echo $base; ?>search.php">Search buses</a>
    <a href="<?php echo $base; ?>my_bookings.php">My bookings</a>
<?php if ($_SESSION["role"] == "administrator" || $_SESSION["role"] == "operator") { ?>
<a href="<?php echo $base; ?>admin/index.php">Admin</a>
<?php } ?>

<a class="log-out" href="<?php echo $base; ?>logout.php">Log Out</a>
<?php } else { ?>
<!-- Shown only when nobody is logged in -->
<a href="<?php //echo $base; ?>register.php">Register</a>
<a href="<?php echo $base; ?>login.php">Log in</a>


<?php } ?>
</nav>
</div>
</header>
<?php
    if (isset($SESSION["full_name"])) { ?>
        Hello, <?php echo htmlspecialchars($_SESSION["full_name"]); ?>
    <?php } ?> 
<main class="container">