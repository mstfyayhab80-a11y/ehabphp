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
session_start(); // لبدء الجلسة

// الاتصال بقاعدة البيانات
$conn = new mysqli("localhost", "root", "", "myforum_db");

// التحقق من الاتصال
if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}

// التحقق إذا تم إرسال النموذج
if (isset($_POST['submit'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // جلب المستخدم من قاعدة البيانات
    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        // التحقق من كلمة المرور
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            echo "تم تسجيل الدخول بنجاح ✅ مرحبا " . $user['username'];
        } else {
            echo "كلمة المرور غير صحيحة ❌";
        }
    } else {
        echo "البريد الإلكتروني غير موجود ❌";
    }
}
?>

<h2>تسجيل الدخول</h2>
<form method="post">
    البريد الإلكتروني: <input type="email" name="email" required><br><br>
    كلمة المرور: <input type="password" name="password" required><br><br>
    <input type="submit" name="submit" value="دخول">
</form>

    
</body>
</html>