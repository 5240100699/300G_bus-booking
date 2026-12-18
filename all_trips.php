<?php
session_start();
// Only logged-in people can see trips, same as search.php
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}
require "includes/db.php";
require "includes/functions.php";

release_expired_holds($conn);      // so the seat counts are correct

// No user input here, so a plain query is safe.
// Only scheduled trips that have not left yet, soonest first.
$result = $conn->query(
    "SELECT t.trip_id, t.departure_time, t.arrival_time, t.fare,
            r.origin, r.destination,
            bu.bus_type, bu.plate_number, bu.capacity, bu.specs,
            (SELECT COUNT(*) FROM booking_seats bs WHERE bs.trip_id = t.trip_id) AS seats_sold
     FROM trips t
     JOIN routes r  ON r.route_id = t.route_id
     JOIN buses  bu ON bu.bus_id  = t.bus_id
     WHERE t.status = 'scheduled' AND t.departure_time > NOW()
     ORDER BY t.departure_time ASC"
);
$trips = $result->fetch_all(MYSQLI_ASSOC);

$page_title = "All trips";
require "includes/header.php";
?>

<h1>All upcoming trips</h1>

<?php if (count($trips) == 0) { ?>
    <div class="card">There are no upcoming trips right now.</div>
<?php } else { ?>

    <div class="table-wrap">
    <table>
        <tr>
            <th>Route</th>
            <th>Bus</th>
            <th>Date</th>
            <th>Departs</th>
            <th>Arrives</th>
            <th>Fare</th>
            <th>Seats left</th>
            <th></th>
        </tr>
        <?php foreach ($trips as $trip) {
            $seats_left = $trip["capacity"] - $trip["seats_sold"];
        ?>
            <tr>
                <td>
                    <?php echo htmlspecialchars($trip["origin"]); ?>
                    to <?php echo htmlspecialchars($trip["destination"]); ?>
                </td>
                <td>
                    <?php echo htmlspecialchars($trip["bus_type"]); ?><br>
                    <small><?php echo htmlspecialchars($trip["plate_number"]); ?></small>
                    <?php if (!empty($trip["specs"])) { ?>
                        <br><small><?php echo htmlspecialchars($trip["specs"]); ?></small>
                    <?php } ?>
                </td>
                <td><?php echo date("D j M Y", strtotime($trip["departure_time"])); ?></td>
                <td><?php echo date("H:i", strtotime($trip["departure_time"])); ?></td>
                <td><?php echo date("H:i", strtotime($trip["arrival_time"])); ?></td>
                <td>GHS <?php echo number_format($trip["fare"], 2); ?></td>
                <td>
                    <?php if ($seats_left == 0) { ?>
                        <strong style="color: #8A2B2B;">Sold out</strong>
                    <?php } else { ?>
                        <?php echo $seats_left; ?> of <?php echo $trip["capacity"]; ?>
                    <?php } ?>
                </td>
                <td>
                    <?php if ($seats_left == 0) { ?>
                        <button type="button" class="btn" disabled>Full</button>
                    <?php } else { ?>
                        <a class="btn" href="seats.php?trip_id=<?php echo $trip["trip_id"]; ?>">Select seats</a>
                    <?php } ?>
                </td>
            </tr>
        <?php } ?>
    </table>
    </div>

<?php } ?>

<?php require "includes/footer.php"; ?>