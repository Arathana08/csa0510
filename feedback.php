<?php
session_start();
include 'db.php';

if (isset($_POST['send'])) {
    $uid = $_SESSION['uid'];
    mysqli_query($conn,
    "INSERT INTO feedback (user_id,message)
     VALUES ('$uid','$_POST[msg]')");
    echo "Feedback Sent";
}
?>
<html>
<body>
<form method="post">
<textarea name="msg" placeholder="Your feedback"></textarea><br>
<button name="send">Send</button>
</form>
</body>
</html>
