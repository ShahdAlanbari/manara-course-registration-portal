<?php
$servername = "localhost";
$username = "root";
$password = "mysql"; 
$dbname = "training_center";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}

if (!isset($_GET['id'])) {
    die("لا يوجد رقم تعريف");
}

$id = $_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = $_POST['full_name'];
    $session_time = $_POST['time'];
    $level = $_POST['level'];
    $goals = isset($_POST['goals']) ? implode(", ", $_POST['goals']) : '';
    $notes = $_POST['notes'];

    $sql = "UPDATE course_registration SET full_name=?, session_time=?, level=?, goals=?, notes=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssi", $full_name, $session_time, $level, $goals, $notes, $id);

    if ($stmt->execute()) {
        header("Location: view_registrations.php?updated=1");
        exit();
    } else {
        echo "❌ فشل التحديث: " . $conn->error;
    }
}

$sql = "SELECT * FROM course_registration WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>تعديل بيانات المتدرب</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>✏️ تعديل بيانات المتدرب</h2>
    <form method="POST">
        <label>الاسم الكامل:</label>
        <input type="text" name="full_name" value="<?php echo htmlspecialchars($row['full_name']); ?>" required>

        <label>الفترة:</label><br>
        <input type="radio" name="time" value="صباحية" <?php if ($row['session_time'] == 'صباحية') echo 'checked'; ?>> صباحية
        <input type="radio" name="time" value="مسائية" <?php if ($row['session_time'] == 'مسائية') echo 'checked'; ?>> مسائية<br><br>

        <label>مستوى الدورة:</label>
        <select name="level" required>
            <option <?php if ($row['level'] == 'مبتدئ') echo 'selected'; ?>>مبتدئ</option>
            <option <?php if ($row['level'] == 'متوسط') echo 'selected'; ?>>متوسط</option>
            <option <?php if ($row['level'] == 'متقدم') echo 'selected'; ?>>متقدم</option>
        </select>

        <label>الهدف من حضور الدورة:</label><br>
        <?php
        $selectedGoals = explode(", ", $row['goals']);
        $goalsList = ["تطوير مهاراتي الوظيفية", "تغيير مجال عملي", "تحسين مهاراتي الشخصية", "بدء مشروع خاص"];
        foreach ($goalsList as $goal) {
            $checked = in_array($goal, $selectedGoals) ? "checked" : "";
            echo "<input type='checkbox' name='goals[]' value='$goal' $checked> $goal<br>";
        }
        ?>

        <label>ملاحظات:</label>
        <textarea name="notes"><?php echo htmlspecialchars($row['notes']); ?></textarea>

        <br>
        <button type="submit">💾 حفظ التعديلات</button>
        <a href="view_registrations.php">🔙 رجوع</a>
    </form>
</div>
</body>
</html>
