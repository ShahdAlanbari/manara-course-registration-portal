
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
            header("Location: welcome.php");
            exit();
        } else {
            $loginErr = "❌ كلمة المرور غير صحيحة.";
        }
    } else {
        $loginErr = "❌ لا يوجد حساب بهذا البريد الإلكتروني.";
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول</title>
    <link rel="stylesheet" href="style-fixed.css">
</head>
<body>

<nav class="top-nav">
    <div class="center-section">
        <div class="contact-link">
            <ul>
                <li><a href="index.html" id="home-link">الرئيسية</a></li>
                <li><a href="courses.html" id="courses-link">الدورات</a></li>
                <li><a href="support.html" id="support-link">الدعم الفني 🛠️</a></li>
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
    <h2 id="page-title">تسجيل الدخول</h2>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
        <label for="email" id="email-label">البريد الإلكتروني:</label>
        <input type="email" id="email" name="email" placeholder="أدخل بريدك الإلكتروني" required>
        
        <label for="password" id="password-label">كلمة المرور:</label>
        <input type="password" id="password" name="password" placeholder="أدخل كلمة المرور" required>
        
        <button type="submit" id="login-btn">تسجيل الدخول</button>
        <p style="color:red;"><?php echo $loginErr; ?></p>
        <p><a href="forgotPassword.php" id="forgot-link">نسيت كلمة المرور؟</a></p>
        <p><a href="register.php" id="register-link">ليس لديك حساب؟ سجل الآن</a></p>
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
