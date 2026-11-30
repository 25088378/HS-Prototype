<?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "hs";

    $conn = new mysqli($servername, $username, $password, $dbname);

    //check connection

    if ($conn ->connect_error) {
        die ("Connection Fail" . $coon->connect_error);
    }

    //echo ("Connected to the database successfully");
?>