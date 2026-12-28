<?php

$conn = mysqli_connect("localhost", "root", "", "realtime_chat_app");

if (!$conn) {
    die("Database connection failed");
}

session_start();

?>