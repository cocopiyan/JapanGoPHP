<?php
// 檔案名稱：api_get_quiz_admin.php
header('Content-Type: application/json; charset=utf-8');

// 1. 資料庫連線 (確認你的 Port 是 3307)
$conn = mysqli_connect("localhost", "root", "", "JapanGo", 3307);

if (!$conn) {
    // 如果連線失敗，回傳錯誤訊息給 JS
    echo json_encode(["success" => false, "message" => "資料庫連線失敗"]);
    exit;
}
mysqli_set_charset($conn, "utf8mb4");

// 2. 抓取資料
$sql = "SELECT * FROM quiz_questions ORDER BY id DESC";
$result = mysqli_query($conn, $sql);

$questions = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $questions[] = $row;
    }
}

// 3. 輸出 JSON 陣列
echo json_encode($questions);

mysqli_close($conn);
?>