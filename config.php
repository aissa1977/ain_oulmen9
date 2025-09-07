<?php
// اتصال قاعدة البيانات
$host = "localhost";
$username = "اسم المستخدم من الاستضافة";
$password = "كلمة المرور من الاستضافة";
$database = "اسم قاعدة البيانات";

// إنشاء الاتصال
$conn = new mysqli($host, $username, $password, $database);

// التحقق من الاتصال
if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}

// تحديد encoding للدعم العربي
$conn->set_charset("utf8mb4");

// دالة تنقية المدخلات
function sanitize_input($data) {
    global $conn;
    return mysqli_real_escape_string($conn, trim(htmlspecialchars($data)));
}

// دالة التحقق من تسجيل الدخول
function is_admin_logged_in() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}
?>