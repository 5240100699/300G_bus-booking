<?php
// admin_nav.php: the small menu shown at the top of every admin page.
// The page sets $admin_page first, so its tab can be highlighted.
if (!isset($admin_page)) {
    $admin_page = "";
}
?>
<div class="tabs">
    <a class="tab <?php if ($admin_page == "dashboard") { echo "active"; } ?>" href="<?php echo $base; ?>admin/index.php">Dashboard</a>
    <a class="tab <?php if ($admin_page == "trips") { echo "active"; } ?>" href="<?php echo $base; ?>admin/trips.php">Trips</a>
    <a class="tab <?php if ($admin_page == "buses") { echo "active"; } ?>" href="<?php echo $base; ?>admin/buses.php">Buses</a>
    <?php if ($is_admin) { ?>
           <?php if ($is_admin) { ?>
        <a class="tab <?php if ($admin_page == "routes") { echo "active"; } ?>" href="<?php echo $base; ?>admin/routes.php">Routes</a>
        <a class="tab <?php if ($admin_page == "staff") { echo "active"; } ?>" href="<?php echo $base; ?>admin/staff.php">Staff</a>
    <?php } ?>
    <?php } ?>
    <a class="tab <?php if ($admin_page == "bookings") { echo "active"; } ?>" href="<?php echo $base; ?>admin/bookings.php">Bookings</a>
</div>
