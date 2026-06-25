<?php
$loginErr = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conn = new mysqli("localhost", "root", "mysql", "training_center");
    if ($conn->connect_error) {
        die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
    }

    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            // تسجيل الدخول ناجح
            header("Location: welcome.html"); // حولي المستخدم لصفحة رئيسية بعد الدخول
            exit();
        } else {
            $loginErr = "❌ كلمة المرور غير صحيحة.";
        }
    } else {
        $loginErr = "❌ لا يوجد حساب بهذا البريد الإلكتروني.";
    }

    $conn->close();
}
?>


<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول</title>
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

<div class="container center-container">
    <img src="banner.jpg" alt="شعار الموقع" class="login-logo">
    <h2>تسجيل الدخول</h2>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
        <label for="email">البريد الإلكتروني:</label>
        <input type="email" id="email" name="email" placeholder="أدخل بريدك الإلكتروني" required>
        
        <label for="password">كلمة المرور:</label>
        <input type="password" id="password" name="password" placeholder="أدخل كلمة المرور" required>
        
        <button type="submit">تسجيل الدخول</button>
        <p style="color:red;"><?php echo $loginErr; ?></p>
        <p><a href="forgotPassword.php">نسيت كلمة المرور؟</a></p>
        <p>ليس لديك حساب؟ <a href="register.php">سجل الآن</a></p>
    </form>
</div>

<div class="contact-bar">
    <p>📧 Contact us: <a href="mailto:support@bookhive.com">support@bookhive.com</a> | 
       واتساب <a href="https://wa.me/966567926760">info@bookhive.com</a> | 
    📞 <a href="tel:+966123456789">+966 123 456 789</a></p>
</div>
<script src="language-switch.js"></script>

</body>
</html>