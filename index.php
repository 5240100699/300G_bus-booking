<?php
session_start();
// Only logged-in people can search
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}
$page_title = "Home";
require_once "includes/header.php";
?>

<div class="hero">
<h1>Book Your Bus Ticket Online</h1>
<p>Search for a bus, choose your seat, pay and get your e-ticket.</p>
</div>

<div class="card">
<h2>Find a bus here</h2>
<?php  if (isset($_SESSION["user_id"])) { ?>
<a  class= "btn" href="search.php">Search Buses</a>
<a class = "btn" href="all_trips.php">View All Trips here</a>
<?php } else { ?>
<p>Please log in to search for buses.</p>
<a  class="btn" href="login.php">Log in</a>
<a class="btn btn-secondary" href="register.php">Create account</a>
<?php } ?>
</div>

<?php require_once "includes/footer.php"; ?>