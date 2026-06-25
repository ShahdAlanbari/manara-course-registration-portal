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

if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = "%" . $_GET['search'] . "%";
    $sql = "SELECT * FROM course_registration 
            WHERE full_name LIKE ? 
            OR goals LIKE ? 
            OR level LIKE ? 
            OR notes LIKE ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $search, $search, $search, $search);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $sql = "SELECT * FROM course_registration";
    $result = $conn->query($sql);
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>المسجلين في الدورة</title>
    <link rel="stylesheet" href="style.css">
	
</head>
<body>
<div class="container">
    <h2>📋 قائمة المسجلين في الدورات</h2>
<form method="GET" class="search-form">
    <input type="text" name="search" class="search-modern" placeholder="🔍 ابحث باسم أو هدف أو ملاحظة...">
</form>


    <?php
if (isset($_GET['deleted'])) {
    echo "<p style='color:green; font-weight:bold;'>✅ تم الحذف بنجاح</p>";
}
if (isset($_GET['updated'])) {
    echo "<p style='color:green; font-weight:bold;'>✅ تم تعديل البيانات بنجاح</p>";
}
?>


    <table>
        <tr>
            <th>الاسم الكامل</th>
            <th>الفترة</th>
            <th>المستوى</th>
            <th>الهدف من الحضور</th>
            <th>ملاحظات</th>
            <th>التعديل</th>
			<th>الحذف</th>

        </tr>

        <?php
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row["full_name"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["session_time"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["level"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["goals"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["notes"]) . "</td>";
				echo "<td> <a href='edit_registration.php?id=" . $row["id"] . "'>✏️ تعديل</a></td>";
                echo "<td><a href='delete_registration.php?id=" . $row["id"] . 
                    "' onclick='return confirm (\"هل أنت متأكد أنك تريد حذف هذا السجل؟\");'> 🗑️ حذف</a></td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='6'>لا يوجد بيانات حالياً</td></tr>";
        }

        $conn->close();
        ?>
		<!-- 
		إذا المستخدم كتب شيء في البحث → زر "🔄 عرض الكل" يظهر ذا ضغط عليه → يرجع للعرض العادي بدون أي فلاتر -->

		<?php if (isset($_GET['search']) && !empty($_GET['search'])): ?>
    <div style="text-align: center; margin-bottom: 20px;">
        <a href="view_registrations.php" style="
            background-color: #2a2ad1;
            color: white;
            padding: 10px 20px;
            border-radius: 30px;
            text-decoration: none;
            font-size: 16px;
            font-weight: bold;
            transition: 0.3s;
        ">🔄 عرض الكل</a>
    </div>
<?php endif; ?>

    </table>
</div>
</body>
</html>
