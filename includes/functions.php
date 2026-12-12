<?php
// functions.php: small helpers shared by several pages.

// Frees the seats of bookings that were started but not paid within 10 minutes.
// Call it near the top of any page that shows or books seats.
function release_expired_holds($conn)
{
    // First free the seats...
    $conn->query(
        "DELETE bs FROM booking_seats bs
         JOIN bookings b ON b.booking_id = bs.booking_id
         WHERE b.status = 'pending' AND b.created_at < (NOW() - INTERVAL 10 MINUTE)"
    );

    // ...then mark those bookings as expired
    $conn->query(
        "UPDATE bookings SET status = 'expired'
         WHERE status = 'pending' AND created_at < (NOW() - INTERVAL 10 MINUTE)"
    );
}