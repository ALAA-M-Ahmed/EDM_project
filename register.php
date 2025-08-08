<?php
// الاتصال بقاعدة البيانات
$conn = new mysqli("localhost", "root", "", "edm_database");

// فحص الاتصال
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// لو الفورم اتبعت
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = $_POST["full_name"];
    $email = $_POST["email"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT); // تشفير الباسورد
    $user_type = $_POST["user_type"];
    $company_name = $_POST["company_name"];
    $company_address = $_POST["company_address"];

    // التأكد إن الإيميل مش مستخدم قبل كده
    $check_query = "SELECT * FROM users WHERE email = '$email'";
    $check_result = $conn->query($check_query);

    if ($check_result->num_rows > 0) {
        echo "<p style='color:red;'>البريد الإلكتروني مستخدم بالفعل.</p>";
    } else {
        // إدخال البيانات
        $sql = "INSERT INTO users (full_name, email, password, user_type, company_name, company_address)
                VALUES ('$full_name', '$email', '$password', '$user_type', '$company_name', '$company_address')";

        if ($conn->query($sql) === TRUE) {
            echo "<p style='color:green;'>تم التسجيل بنجاح! <a href='login.php'>تسجيل الدخول</a></p>";
        } else {
            echo "حدث خطأ: " . $conn->error;
        }
    }
}
?>

<!-- نموذج التسجيل -->
<form method="POST" action="">
    <label>الاسم بالكامل:</label><br>
    <input type="text" name="full_name" required><br><br>

    <label>البريد الإلكتروني:</label><br>
    <input type="email" name="email" required><br><br>

    <label>كلمة المرور:</label><br>
    <input type="password" name="password" required><br><br>

    <label>نوع المستخدم:</label><br>
    <select name="user_type" required>
        <option value="client">عميل</option>
        <option value="admin">أدمن</option>
    </select><br><br>

    <label>اسم الشركة (اختياري):</label><br>
    <input type="text" name="company_name"><br><br>

    <label>عنوان الشركة (اختياري):</label><br>
    <input type="text" name="company_address"><br><br>

    <input type="submit" value="تسجيل">
</form>
