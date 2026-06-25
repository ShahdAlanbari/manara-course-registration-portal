<?php
$servername = "localhost";
$username = "root";
$password = "mysql"; 
$dbname = "training_center";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM course_registration WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        // نرجع لصفحة العرض مع رسالة نجاح
        header("Location: view_registrations.php?deleted=1");
        exit();
    } else {
        echo "❌ فشل الحذف: " . $conn->error;
    }

    $stmt->close();
}

$conn->close();
?>
