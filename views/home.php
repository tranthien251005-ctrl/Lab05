<!DOCTYPE html>
<html>
<head>
    <title>Mini MVC</title>
</head>
<body>
    <h1><?php echo $message; ?></h1>
    <p><?php echo $studentInfo; ?></p>
    
    <h2>Thông tin từ Model:</h2>
    <ul>
        <li>Controller: HomeController::index()</li>
        <li>View: views/home.php</li>
        <li>Model: Student::getInfo()</li>
    </ul>
    
    <p>URL hiện tại: index.php?page=home</p>
</body>
</html>