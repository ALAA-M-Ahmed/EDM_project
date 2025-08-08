<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_type = $_POST['user_type'];

    if ($user_type == 'admin') {
        header("Location: admin_login.php");
        exit();
    } else {
        header("Location: services.html");
        exit();
    }
}
?>
