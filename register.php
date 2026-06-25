<?php
$registerMsg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conn = new mysqli("localhost", "root", "mysql", "training_center");
    if ($conn->connect_error) {
        die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
    }

    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $userType = $_POST['user_type'];

    // التحقق من صحة البريد الإلكتروني
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $registerMsg = "❌ البريد الإلكتروني غير صحيح.";
    }
    // التحقق من قوة كلمة المرور
    elseif (
        strlen($password) < 8 ||
        !preg_match('/[A-Z]/', $password) ||
        !preg_match('/[a-z]/', $password) ||
        !preg_match('/[0-9]/', $password) ||
        !preg_match('/[\W_]/', $password) // رموز خاصة
    ) {
        $registerMsg = "❌ كلمة المرور يجب أن تحتوي على 8 أحرف على الأقل، حرف كبير، رقم، ورمز خاص.";
    }
    else {
        $sql = "SELECT * FROM users WHERE email='$email'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $registerMsg = "❌ البريد الإلكتروني مستخدم بالفعل.";
        } else {
			$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $insert_sql = "INSERT INTO users (name, phone, email, password, user_type) 
                           VALUES ('$name', '$phone', '$email', '$hashedPassword', '$userType')";
            if ($conn->query($insert_sql) === TRUE) {
                $registerMsg = "✅ تم إنشاء الحساب بنجاح. <a href='login.php'>تسجيل الدخول الآن</a>";
            } else {
                $registerMsg = "❌ خطأ أثناء إنشاء الحساب.";
            }
        }
    }

    $conn->close();
}
?>


<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إنشاء حساب</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="top-nav">
    <div class="center-section">
        <div class="contact-link">
            <ul>
                <li><a href="index.html">الرئيسية</a></li>
                <li><a href="courses.html">الدورات</a></li>
                <li><a href="support.html">الدعم الفني 🛠️</a></li>
            </ul>
        </div>
        <div class="language-selector">
            <select id="language" name="language">
                <option value="ar">العربية</option>
                <option value="en">English</option>
            </select>
        </div>
    </div>
</nav>

<div class="container">
    <h2>إنشاء حساب جديد</h2>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
        <label for="name">الاسم الكامل:</label>
        <input type="text" id="name" name="name" required>

        <label for="phone">رقم الجوال:</label>
        <input type="tel" id="phone" name="phone" required>

        <label for="email">البريد الإلكتروني:</label>
        <input type="email" id="email" name="email" required>

        <label for="password">كلمة المرور:</label>
        <input type="password" id="password" name="password" required>

        <label for="user-type">نوع المستخدم:</label>
        <select id="user_type" name="user_type" required>
            <option value="">اختر نوع المستخدم</option>
            <option value="student">متدرب</option>
            <option value="instructor">مدرب</option>
        </select>

        <button type="submit">إنشاء الحساب</button>
        <p style="color:red;"><?php echo $registerMsg; ?></p>
    </form>

    <p>لديك حساب بالفعل؟ <a href="login.php">سجل الدخول</a></p>
</div>

<div class="contact-bar">
    <p>📧 Contact us: <a href="mailto:support@bookhive.com">support@bookhive.com</a> | 
       واتساب <a href="https://wa.me/966567926760">info@bookhive.com</a> | 
    📞 <a href="tel:+966123456789">+966 123 456 789</a></p>
</div>

</body>
</html>