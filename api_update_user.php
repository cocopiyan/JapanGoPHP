<?php
header('Content-Type: application/json');
// 確保 Port 為 3307
$conn = mysqli_connect("localhost", "root", "", "JapanGo", 3307);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $real_name = $_POST['real_name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $password = $_POST['password']; 

    if (!empty($password)) {
        // 💡 重點：因為你的登入頁面用 password_verify，所以這裡必須用 password_hash 加密
        // 這樣存進去才會是那串「亂碼」，登入時才能成功比對
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $sql = "UPDATE users SET real_name = ?, phone = ?, email = ?, password = ? WHERE username = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "sssss", $real_name, $phone, $email, $hashed_password, $username);
    } else {
        // 如果沒填密碼，就不更新 password 欄位
        $sql = "UPDATE users SET real_name = ?, phone = ?, email = ? WHERE username = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ssss", $real_name, $phone, $email, $username);
    }

    if (mysqli_stmt_execute($stmt)) {
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["success" => false, "message" => "更新失敗：" . mysqli_error($conn)]);
    }
}
?>