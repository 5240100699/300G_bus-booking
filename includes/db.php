<?php
    // db.php: connects PHP to the MySQL database.
    // Every page that needs the database will include this file.

    $server = "localhost";
    $username = "root";
    $password = "Kakape7890@";
    $db_name = "bus_booking";

    $conn = new mysqli($server, $username, $password,  $db_name);
    // Make mysqli stop with a clear error message if something goes wrong
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    // Makes sure special characters (like é or ₵) are saved correctly
    $conn->set_charset("utf8mb4");
    if(!$conn) {
        die($conn->connect_error);
    } else {
       // echo "Connected Successfully <br>";
    }   
?>