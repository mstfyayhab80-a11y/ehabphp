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
// الاتصال بقاعدة البيانات
$conn = new mysqli("localhost", "root", "", "myforum_db");

// التحقق من الاتصال
if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}

// التحقق إذا تم إرسال النموذج
if (isset($_POST['submit'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // إدخال البيانات في جدول users
    $sql = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password')";
    if ($conn->query($sql) === TRUE) {
        echo "تم تسجيلك بنجاح ✅";
    } else {
        echo "خطأ: " . $conn->error;
    }
}
?>

<h2>تسجيل مستخدم جديد</h2>
<form method="post">
    اسم المستخدم: <input type="text" name="username" required><br><br>
    البريد الإلكتروني: <input type="email" name="email" required><br><br>
    كلمة المرور: <input type="password" name="password" required><br><br>
    <input type="submit" name="submit" value="تسجيل">
</form>


    
</body>
</html>