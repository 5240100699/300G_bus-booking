<?php
    session_start();
    //forget everything about this user
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit;
    ?>