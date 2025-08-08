<?php
session_start();

// الاتصال بقاعدة البيانات
$conn = new mysqli("localhost", "root", "", "edm_database");

// التحقق من الاتصال
if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}

// التحقق من أن البيانات تم إرسالها
if (isset($_POST['email']) && isset($_POST['password'])) {

    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password']; // بلاش real_escape هنا عشان هنستخدم password_verify

    // استعلام لإيجاد المستخدم حسب الإيميل فقط
    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // التحقق من كلمة المرور المشفرة
        if (password_verify($password, $user['password'])) {
            // تخزين بيانات المستخدم في الـ Session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_type'] = $user['user_type'];

            // التوجيه حسب نوع المستخدم
            if ($user['user_type'] === 'admin') {
                header("Location: admin_login.php");
            } else {
                header("Location: EDM.html");
            }
            exit();
        } else {
            echo "<p style='color:red; text-align:center;'>كلمة المرور غير صحيحة.</p>";
        }
    } else {
        echo "<p style='color:red; text-align:center;'>البريد الإلكتروني غير مسجل.</p>";
    }

} else {
    echo "<p style='color:red; text-align:center;'>يرجى ملء جميع الحقول.</p>";
}

$conn->close();
?>
