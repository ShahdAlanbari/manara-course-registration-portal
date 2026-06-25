<?php
$servername = "localhost";
$username = "root";
$password = "mysql"; // حسب إعدادك
$dbname = "training_center";

// الاتصال بقاعدة البيانات
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}

// استقبال البيانات
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

// الاستعلام عن المستخدم
$sql = "SELECT * FROM users WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

// التحقق من وجود المستخدم
if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();

    // التحقق من كلمة المرور المشفّرة
    if (password_verify($password, $user['password'])) {
        // تسجيل الدخول ناجح
header("Location: welcome.html?name=" . urlencode($user['name']));
exit();

    } else {
        header("Location: login.html?error=wrongpass");
exit;

    }
} else {
   header("Location: login.html?error=noaccount");
exit;

}

$stmt->close();
$conn->close();
?>
