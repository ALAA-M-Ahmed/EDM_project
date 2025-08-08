<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "edm_database"; // اسم القاعدة الصحيح

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = $conn->real_escape_string($_POST['full_name'] ?? '');
    $email = $conn->real_escape_string($_POST['email'] ?? '');
    $password = $conn->real_escape_string($_POST['password'] ?? '');
    $company_name = $conn->real_escape_string($_POST['company_name'] ?? '');
    $company_address = $conn->real_escape_string($_POST['company_address'] ?? '');

    $sql = "INSERT INTO users (full_name, email, password, company_name, company_address, user_type)
            VALUES ('$full_name', '$email', '$password', '$company_name', '$company_address', 'user')";

    if ($conn->query($sql) === TRUE) {
        header("Location: services.html"); // 👈 التوجيه بعد التسجيل
        exit();
    } else {
        echo "<h2 style='color:red; text-align:center; margin-top:30px;'>خطأ أثناء التسجيل: " . $conn->error . "</h2>";
    }

    $conn->close();
} else {
    echo "<h2>الرجاء استخدام النموذج الصحيح لإرسال البيانات.</h2>";
}
?>

