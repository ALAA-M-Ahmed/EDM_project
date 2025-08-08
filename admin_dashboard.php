<?php
session_start();

// لو الأدمن مش مسجل دخوله، يتم تحويله لصفحة تسجيل الدخول
if (!isset($_SESSION["admin_logged_in"])) {
    header("Location: admin_login.php");
    exit();
}
?>

<?php
// الاتصال بقاعدة البيانات
$conn = new mysqli("localhost", "root", "", "edm_database");

// التأكد من الاتصال
if ($conn->connect_error) {
    die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
}

// جلب بيانات المستخدمين
$sql = "SELECT id, full_name, email FROM users";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>لوحة تحكم الادمن</title>
    <style>
        body { font-family: Arial; direction: rtl; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: center; }
        th { background-color: #f2f2f2; }
        h2 { color: #333; }
    </style>
</head>
<body>
    <h2>👨‍💼 لوحة تحكم الأدمن - المستخدمين المسجلين</h2>

    <table>
        <tr>
            <th>الرقم</th>
            <th>الاسم</th>
            <th>البريد الإلكتروني</th>
        </tr>
        <?php
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr><td>".$row["id"]."</td><td>".$row["full_name"]."</td><td>".$row["email"]."</td></tr>";
            }
        } else {
            echo "<tr><td colspan='3'>لا يوجد مستخدمين مسجلين.</td></tr>";
        }
        ?>
    </table>
</body>
</html>
