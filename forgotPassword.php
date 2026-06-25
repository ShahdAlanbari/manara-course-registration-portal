<?php
// الاتصال بقاعدة البيانات
$servername = "localhost";
$username = "root";
$password = "mysql"; // أو حسب الباسورد بجهازك
$dbname = "training_center";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
}

$resetMsg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];

    // البحث عن الإيميل
    $sql = "SELECT * FROM users WHERE email=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // توليد كلمة مرور جديدة عشوائية
        $newPassword = substr(str_shuffle('abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%'), 0, 10);
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

        // تحديث كلمة المرور الجديدة في قاعدة البيانات
        $updateSql = "UPDATE users SET password=? WHERE email=?";
        $updateStmt = $conn->prepare($updateSql);
        $updateStmt->bind_param("ss", $hashedPassword, $email);
        $updateStmt->execute();

        $resetMsg = "✅ كلمة مرور جديدة (مؤقتة): <strong>$newPassword</strong><br>يرجى استخدامها لتسجيل الدخول وتغييرها لاحقاً.";
    } else {
        $resetMsg = "❌ البريد الإلكتروني غير موجود.";
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>استعادة كلمة المرور</title>
    <link rel="stylesheet" href="style.css"> <!-- رابط ملف التنسيق حقك -->
</head>
<body>

<div class="container">
    <h2>🔐 استعادة كلمة المرور</h2>

    <form method="POST" action="forgotPassword.php">
        <label for="email">البريد الإلكتروني:</label>
        <input type="email" id="email" name="email" required placeholder="ادخل بريدك المسجّل">
        <button type="submit">إرسال</button>
    </form>

    <div style="margin-top: 20px; color: green; font-weight:bold;">
        <?php echo $resetMsg; ?>
    </div>

    <p><a href="login.php">🔙 الرجوع إلى تسجيل الدخول</a></p>
</div>

</body>
</html>

