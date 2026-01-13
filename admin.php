<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="style.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <?php
session_start();

// هنا يمكننا وضع تحقق بسيط للمشرف
$admin_password = "12345"; // كلمة مرور المشرف (يمكنك تغييرها)

// التحقق إذا تم إرسال كلمة مرور المشرف
if (!isset($_SESSION['admin_logged_in'])) {
    if (isset($_POST['admin_pass'])) {
        if ($_POST['admin_pass'] === $admin_password) {
            $_SESSION['admin_logged_in'] = true;
        } else {
            echo "كلمة المرور غير صحيحة ❌";
        }
    } else {
        // عرض نموذج تسجيل دخول المشرف
        ?>
        <h2>تسجيل دخول المشرف</h2>
        <form method="post">
            كلمة مرور المشرف: <input type="password" name="admin_pass" required><br><br>
            <input type="submit" value="دخول">
        </form>
        <?php
        exit;
    }
}

// الاتصال بقاعدة البيانات
$conn = new mysqli("localhost", "root", "", "myforum_db");
if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}

// حذف الإعلان إذا تم طلب الحذف
if (isset($_GET['delete'])) {
    $ad_id = $_GET['delete'];
    $conn->query("DELETE FROM ads WHERE id='$ad_id'");
}

// جلب كل الإعلانات
$sql = "SELECT ads.id, ads.title, ads.description, users.username 
        FROM ads 
        INNER JOIN users ON ads.user_id = users.id 
        ORDER BY ads.id DESC";
$result = $conn->query($sql);
?>

<h2>لوحة المشرف - إدارة الإعلانات</h2>

<?php
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<div style='border:1px solid #ccc; padding:10px; margin-bottom:10px;'>";
        echo "<h3>" . $row['title'] . "</h3>";
        echo "<p>" . $row['description'] . "</p>";
        echo "<small>تم الإضافة بواسطة: " . $row['username'] . "</small><br>";
        echo "<a href='admin.php?delete=" . $row['id'] . "'>حذف الإعلان</a>";
        echo "</div>";
    }
} else {
    echo "لا توجد إعلانات حتى الآن.";
}
?>

    
</body>
</html>