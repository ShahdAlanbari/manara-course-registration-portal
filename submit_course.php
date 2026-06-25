
<?php
// الاتصال بقاعدة البيانات
$servername = "localhost";
$username = "root";
$password = "mysql";
$dbname = "training_center";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}
// استقبال بيانات النموذج

$full_name = $_POST['full_name'] ?? '';
$session_time = $_POST['time'] ?? '';
$level = $_POST['level'] ?? '';
$goals = isset($_POST['goals']) ? implode(", ", $_POST['goals']) : '';
$notes = $_POST['notes'] ?? '';
// تجهيز الاستعلام

$sql = "INSERT INTO course_registration (full_name, session_time, level, goals, notes)
        VALUES (?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sssss", $full_name, $session_time, $level, $goals, $notes);

if ($stmt->execute()) {
    // ✅ تم الحفظ بنجاح → نوجه المستخدم
    header("Location: course_success.html");
    exit;
} else {
    echo "❌ حدث خطأ أثناء التسجيل: " . $conn->error;
}

$stmt->close();
$conn->close();
?>
