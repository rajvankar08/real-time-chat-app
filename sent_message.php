<?php
include "db.php";

$sender = $_SESSION['user_id'];
$receiver = $_POST['receiver'];
$message = mysqli_real_escape_string($conn, $_POST['message']);

mysqli_query($conn, "INSERT INTO messages
(sender_id, receiver_id, message)
VALUES ('$sender', '$receiver', '$message')");
?>