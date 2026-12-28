<?php
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$users = mysqli_query($conn, "SELECT * FROM users WHERE id != '$user_id'");

$selected_user = $_GET['user'] ?? 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Chat</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="chat-container">

    <div class="sidebar">
        <h2>ChatWave</h2>

        <p>Welcome, <b><?php echo $_SESSION['username']; ?></b></p>

        <a href="logout.php">Logout</a>

        <h3>Users</h3>

        <?php while ($user = mysqli_fetch_assoc($users)) { ?>

            <a class="user" href="chat.php?user=<?php echo $user['id']; ?>">
                <?php echo $user['username']; ?>
            </a>

        <?php } ?>
    </div>

    <div class="chat-area">

        <?php if ($selected_user) { ?>

            <div id="messages"></div>

            <form id="messageForm">
                <input type="hidden" id="receiver" value="<?php echo $selected_user; ?>">

                <input type="text" id="message" placeholder="Type a message..." required>

                <button type="submit">Send</button>
            </form>

        <?php } else { ?>

            <div class="welcome">
                <h2>Select a user to start chatting</h2>
            </div>

        <?php } ?>

    </div>

</div>

<script>
let receiver = document.getElementById("receiver");

if (receiver) {

    function loadMessages() {
        fetch("get_message.php?receiver=" + receiver.value)
        .then(response => response.text())
        .then(data => {
            document.getElementById("messages").innerHTML = data;
        });
    }

    loadMessages();
    setInterval(loadMessages, 1000);

    document.getElementById("messageForm").onsubmit = function(e) {

        e.preventDefault();

        let message = document.getElementById("message").value;

        fetch("sent_message.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: "receiver=" + receiver.value +
                  "&message=" + encodeURIComponent(message)
        });

        document.getElementById("message").value = "";
        loadMessages();
    };
}
</script>

</body>
</html>