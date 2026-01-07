<?php
header('Content-Type: application/json; charset=utf-8');
session_start();

// 1. 資料庫連線
$host = "localhost";
$user = "root";
$password = "";
$dbname = "JapanGo";
$port = 3307;

$conn = mysqli_connect($host, $user, $password, $dbname, $port);
if (!$conn) {
    echo json_encode(['success' => false, 'message' => '資料庫連線失敗']);
    exit;
}
mysqli_set_charset($conn, "utf8mb4");

// 2. 取得操作行為
$action = $_POST['action'] ?? '';

if ($action === 'add') {
    // 獲取並清理輸入資料
    $category = $_POST['category'] ?? 'internal';
    $question = $_POST['question'] ?? '';
    $option_a = $_POST['option_a'] ?? '';
    $option_b = $_POST['option_b'] ?? '';
    $option_c = $_POST['option_c'] ?? '';
    $option_d = $_POST['option_d'] ?? '';
    $answer   = $_POST['answer']   ?? 'A';
    $explanation = $_POST['explanation'] ?? '';

    if (empty($question) || empty($option_a)) {
        echo json_encode(['success' => false, 'message' => '題目與選項不得為空']);
        exit;
    }

    // 寫入資料庫 (使用 Prepared Statement 避免 SQL 注入)
    $stmt = $conn->prepare("INSERT INTO quiz_questions (category, question, option_a, option_b, option_c, option_d, answer, explanation) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssss", $category, $question, $option_a, $option_b, $option_c, $option_d, $answer, $explanation);

    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => $conn->error]);
    }
    $stmt->close();

} elseif ($action === 'delete') {
    $id = intval($_POST['id'] ?? 0);

    if ($id > 0) {
        $stmt = $conn->prepare("DELETE FROM quiz_questions WHERE id = ?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => '刪除失敗']);
        }
        $stmt->close();
    } else {
        echo json_encode(['success' => false, 'message' => '無效的 ID']);
    }

} else {
    echo json_encode(['success' => false, 'message' => '未定義的操作']);
}

mysqli_close($conn);
?>