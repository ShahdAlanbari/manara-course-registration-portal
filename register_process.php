<?php
$servername = "localhost";
$username = "root";
$password = "mysql";
$dbname = "training_center";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}

$name = $_POST['name'] ?? '';
$phone = $_POST['phone'] ?? '';
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$userType = $_POST['user_type'] ?? '';

// 🔍 التحقق إذا البريد موجود مسبقًا
$check_sql = "SELECT id FROM users WHERE email = ?";
$check_stmt = $conn->prepare($check_sql);
$check_stmt->bind_param("s", $email);
$check_stmt->execute();
$check_result = $check_stmt->get_result();

if ($check_result->num_rows > 0) {
    // ❌ البريد مكرر
    header("Location: register.html?error=duplicate");
    exit;
}

// 🔐 تشفير كلمة المرور
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// ✅ تسجيل المستخدم الجديد
$sql = "INSERT INTO users (name, phone, email, password, user_type) VALUES (?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssss", $name, $phone, $email, $hashedPassword, $userType);

if ($stmt->execute()) {
    header("Location: login.html?registered=1");
    exit;
} else {
    echo "❌ خطأ: " . $conn->error;
}

$stmt->close();
$conn->close();
?>
