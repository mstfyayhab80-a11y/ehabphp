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

// التحقق إذا كان المستخدم مسجل دخول
if (!isset($_SESSION['user_id'])) {
    echo "عليك تسجيل الدخول أولاً ❌";
    exit;
}

// الاتصال بقاعدة البيانات
$conn = new mysqli("localhost", "root", "", "myforum_db");
if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}

// التحقق إذا تم إرسال النموذج
if (isset($_POST['submit'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $user_id = $_SESSION['user_id'];

    // إدخال الإعلان في جدول ads
    $sql = "INSERT INTO ads (user_id, title, description) VALUES ('$user_id', '$title', '$description')";
    if ($conn->query($sql) === TRUE) {
        echo "تم إضافة الإعلان بنجاح ✅";
    } else {
        echo "خطأ: " . $conn->error;
    }
}
?>

<h2>إضافة إعلان جديد</h2>
<form method="post">
    عنوان الإعلان: <input type="text" name="title" required><br><br>
    وصف الإعلان: <textarea name="description" required></textarea><br><br>
    <input type="submit" name="submit" value="إضافة">
</form>

    
</body>
</html>