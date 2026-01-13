<!DOCTYPE html>
<html lang="en">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
session_start();
$conn = new mysqli("localhost", "root", "", "myforum_db");
if ($conn->connect_error) die("فشل الاتصال: " . $conn->connect_error);

$sql = "SELECT ads.id, ads.title, ads.description, users.username 
        FROM ads 
        INNER JOIN users ON ads.user_id = users.id 
        ORDER BY ads.id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>منتدى الإعلانات</title>
    <link rel="stylesheet" href="style.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="mb-4">جميع الإعلانات</h2>

    <?php
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo '<div class="card mb-3">';
            echo '<div class="card-body">';
            echo '<h5 class="card-title">' . $row['title'] . '</h5>';
            echo '<p class="card-text">' . $row['description'] . '</p>';
            echo '<p class="text-muted">تم الإضافة بواسطة: ' . $row['username'] . '</p>';
            echo '</div></div>';
        }
    } else {
        echo '<div class="alert alert-info">لا توجد إعلانات حتى الآن.</div>';
    }
    ?>
</div>

</body>
</html>

    
</body>
</html>

