<?php
header('Content-Type: application/json; charset=utf-8');
// 1. 資料庫連線
$conn = mysqli_connect("localhost", "root", "", "JapanGo", 3307);

if (!$conn) {
    echo json_encode(["error" => "連線失敗"]);
    exit;
}
mysqli_set_charset($conn, "utf8mb4");

// 2. 獲取參數：如果是 'all' 則抓全部，否則按分類抓
$category = isset($_GET['category']) ? $_GET['category'] : 'all';

if ($category === 'all') {
    $sql = "SELECT * FROM quiz_questions ORDER BY id DESC";
    $result = mysqli_query($conn, $sql);
} else {
    $sql = "SELECT * FROM quiz_questions WHERE category = ? ORDER BY id DESC";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $category);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
}

$questions = [];
while ($row = mysqli_fetch_assoc($result)) {
    // 💡 後台管理不需要轉換格式，直接回傳原始資料最保險
    $questions[] = $row; 
}

echo json_encode($questions);
mysqli_close($conn);
?>