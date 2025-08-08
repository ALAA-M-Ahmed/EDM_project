<?php
session_start();

// لو المستخدم مسجل دخوله بالفعل، نحوله على صفحته على طول
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['user_type'] === 'admin') {
        header("Location: admin.php");
    } else {
        header("Location: user_form.php");
    }
    exit();
}
?>

<!-- HTML Form -->
<!DOCTYPE html>
<html>
<head>
    <title>تسجيل الدخول</title>
</head>
<body>
    <form action="login_process.php" method="POST">
        <label for="email">البريد الإلكتروني:</label>
        <input type="email" name="email" required><br>

        <label for="password">كلمة المرور:</label>
        <input type="password" name="password" required><br>

        <input type="submit" value="تسجيل الدخول">
    </form>
</body>
</html>
