<?php
// double_booking_test.php: automated test.
// Run it from the terminal, not the browser:
//   C:\xampp\php\php.exe tests\double_booking_test.php

// If someone opens this in a browser, stop.
if (PHP_SAPI !== "cli") {
    exit("Run this test from the terminal, not from the browser.\n");
}

// Connect to the database, the same way every page does
require __DIR__ . "/../includes/db.php";

// The scoreboard
$passed = 0;
$failed = 0;

// check() is a small helper. You give it a description and true or false.
// If it is true it prints PASS, if it is false it prints FAIL, and it updates the score.
function check($description, $ok)
{
    global $passed, $failed;

    if ($ok) {
        $passed++;
        echo "PASS  $description\n";
    } else {
        $failed++;
        echo "FAIL  $description\n";
    }
}

// ----- THE REAL CHECKS WILL GO HERE (pieces 2, 3 and 4) -----
// ----- PIECE 2: two passengers and one seat -----

// Two separate connections act like two passengers using the site at the same moment.
// $ama is the connection db.php already made. $kofi is a brand new one.
$ama  = $conn;
$kofi = new mysqli($server, $username, $password, $db_name);

// Remove leftovers from an earlier run. Our test bookings always start with "TEST".
$ama->query("DELETE FROM bookings WHERE reference LIKE 'TEST%'");

// Find a trip, and a SECOND trip that uses the same bus
$row = $ama->query(
    "SELECT t1.trip_id, t1.bus_id, t2.trip_id AS other_trip_id
     FROM trips t1
     JOIN trips t2 ON t2.bus_id = t1.bus_id AND t2.trip_id <> t1.trip_id
     LIMIT 1"
)->fetch_assoc();

// Find a passenger to book for
$passenger = $ama->query("SELECT user_id FROM users WHERE role = 'passenger' LIMIT 1")->fetch_row();

if (!$row || !$passenger) {
    exit("Sample data is missing. Import database.sql first.\n");
}

$user_id       = (int) $passenger[0];
$trip_id       = (int) $row["trip_id"];
$other_trip_id = (int) $row["other_trip_id"];

// Find the first seat of that bus
$seat_id = (int) $ama->query(
    "SELECT seat_id FROM seats WHERE bus_id = " . (int) $row["bus_id"] . " ORDER BY seat_id LIMIT 1"
)->fetch_row()[0];

echo "Testing seat $seat_id on trip $trip_id\n\n";

check("Found sample data to test with", $user_id > 0 && $trip_id > 0 && $seat_id > 0);

// ----- PIECE 3: Ama and Kofi both want the same seat -----

// Books one seat for a passenger. If the seat is already taken, MySQL refuses
// and PHP throws an error (a mysqli_sql_exception).
function book_seat($db, $user_id, $trip_id, $seat_id, $reference)
{
    $db->begin_transaction();
    try {
        $stmt = $db->prepare(
            "INSERT INTO bookings (reference, user_id, trip_id, total_amount) VALUES (?, ?, ?, 0)"
        );
        $stmt->bind_param("sii", $reference, $user_id, $trip_id);
        $stmt->execute();
        $booking_id = $db->insert_id;
        $stmt->close();

        $stmt = $db->prepare(
            "INSERT INTO booking_seats (booking_id, seat_id, trip_id) VALUES (?, ?, ?)"
        );
        $stmt->bind_param("iii", $booking_id, $seat_id, $trip_id);
        $stmt->execute();
        $stmt->close();

        $db->commit();
    } catch (mysqli_sql_exception $e) {
        $db->rollback();      // undo everything, including the booking row
        throw $e;             // pass the error on to whoever called this function
    }
}

// Check 1: Ama books the seat. This should work.
$worked = false;
try {
    book_seat($ama, $user_id, $trip_id, $seat_id, "TESTAMA");
    $worked = true;
} catch (mysqli_sql_exception $e) {
    echo "  (error: " . $e->getMessage() . ")\n";
}
check("Ama can book a free seat", $worked);

// Check 2: Kofi tries the SAME seat on the SAME trip. The database must refuse.
$refused = false;
try {
    book_seat($kofi, $user_id, $trip_id, $seat_id, "TESTKOFI");
} catch (mysqli_sql_exception $e) {
    $refused = ($e->getCode() == 1062);     // 1062 = "duplicate": the UNIQUE rule said no
}
check("Kofi is REFUSED the same seat on the same trip", $refused);

// Check 3: Kofi's refused booking must leave NOTHING behind.
// Because of rollback(), the "TESTKOFI" booking row should not exist.
$stmt = $ama->prepare("SELECT COUNT(*) AS total FROM bookings WHERE reference = 'TESTKOFI'");
$stmt->execute();
$total = $stmt->get_result()->fetch_assoc()["total"];
$stmt->close();
check("The refused booking was rolled back (no leftover row)", $total == 0);

// Check 4: the SAME seat on a DIFFERENT trip must still be bookable.
// The rule is "one seat per trip", not "one seat ever".
$allowed = false;
try {
    book_seat($kofi, $user_id, $other_trip_id, $seat_id, "TESTKOFI2");
    $allowed = true;
} catch (mysqli_sql_exception $e) {
    echo "  (error: " . $e->getMessage() . ")\n";
}
check("The same seat on a different trip can still be booked", $allowed);

// Clean up: delete every test booking (their seats are deleted with them).
$ama->query("DELETE FROM bookings WHERE reference LIKE 'TEST%'");



//check("Connected to the database", $conn->query("SELECT 1") !== false);

// Print the final score
echo "\n$passed passed, $failed failed\n";