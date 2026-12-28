<?php
include "db.php";

$sender = $_SESSION['user_id'];
$receiver = $_GET['receiver'];

$sql = "SELECT messages.*, users.username
        FROM messages
        JOIN users ON messages.sender_id = users.id
        WHERE (sender_id='$sender' AND receiver_id='$receiver')
        OR (sender_id='$receiver' AND receiver_id='$sender')
        ORDER BY messages.id ASC";

$result = mysqli_query($conn, $sql);

while ($row = mysqli_fetch_assoc($result)) {

    if ($row['sender_id'] == $sender) {
        echo "<div class='my-message'>";
        echo htmlspecialchars($row['message']);
        echo "</div>";
    } else {
        echo "<div class='their-message'>";
        echo "<b>" . htmlspecialchars($row['username']) . "</b><br>";
        echo htmlspecialchars($row['message']);
        echo "</div>";
    }
}
?>