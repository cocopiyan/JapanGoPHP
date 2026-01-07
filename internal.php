<?php
session_start();
// 1. 資料庫連線
$conn = mysqli_connect("localhost", "root", "", "JapanGo", 3307);
mysqli_set_charset($conn, "utf8mb4");

// 2. 💡 關鍵：從 quiz_questions 讀取「國內」分類的題目作為資訊來源
$sql = "SELECT question, explanation FROM quiz_questions WHERE category = 'internal' ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
$quiz_notes = [];
while ($row = mysqli_fetch_assoc($result)) {
    $quiz_notes[] = $row;
}

// 3. 判斷登入狀態
$isLoggedIn = isset($_SESSION['user_id']);
$userName = $isLoggedIn ? $_SESSION['real_name'] : '';
?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <title>JapanGo｜日本國內旅遊須知</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="indexstyle.css">
    <style>
        /* 布局優化 */
        .container { max-width: 1000px; margin: 30px auto; display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; padding: 0 20px; }
        .card { background: white; padding: 25px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.08); border-top: 5px solid #1e90ff; }
        .card h2 { font-size: 18px; color: #1e90ff; margin-bottom: 15px; border-bottom: 1px solid #eee; padding-bottom: 10px; }
        .note-text { font-size: 15px; color: #444; line-height: 1.6; margin-bottom: 10px; }
        .explanation-box { font-size: 13px; color: #666; background: #f0f7ff; padding: 10px; border-radius: 8px; border-left: 3px solid #1e90ff; }
        .user-status { background: #fff; padding: 10px 20px; text-align: right; font-size: 13px; border-bottom: 1px solid #eee; }
    </style>
</head>
<body>

<?php if ($isLoggedIn): ?>
    <div class="user-status">👋 您好，<?php echo htmlspecialchars($userName); ?>！讀完這些須知，測驗會更拿手喔。</div>
<?php endif; ?>

<header>
    <h1>日本國內旅遊須知</h1>
    <p>資料同步自：雲端題庫系統</p>
</header>

<nav class="navbar">
    <ul>
        <li onclick="location.href='index.php'">首頁</li>
        <li onclick="location.href='customs.php'">入境注意</li>
        <li onclick="location.href='internal.php'">國內注意</li>
        <li onclick="location.href='Entryquiz.php'">入境 Q&A</li>
        <li onclick="location.href='quiz.php'">國內 Q&A</li>
        <li onclick="location.href='japanese.php'">日文學習</li>
    </ul>
</nav>

<div class="container">
    <?php if (count($quiz_notes) > 0): ?>
        <?php foreach ($quiz_notes as $item): ?>
            <div class="card">
                <h2>📍 文化重點</h2>
                <div class="note-text"><strong>問：</strong><?php echo htmlspecialchars($item['question']); ?></div>
                <div class="explanation-box">
                    <strong>💡 攻略：</strong><?php echo htmlspecialchars($item['explanation']); ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p style="grid-column: 1/-1; text-align: center; color: #999;">目前題庫中尚無資料，請至後台新增。</p>
    <?php endif; ?>
</div>

<div style="text-align: center; margin: 40px 0;">
    <button onclick="location.href='quiz.php'" style="padding: 15px 40px; background: #1e90ff; color: white; border: none; border-radius: 50px; font-weight: bold; cursor: pointer; font-size: 18px; box-shadow: 0 4px 15px rgba(30,144,255,0.4);">
        立即前往知識測驗
    </button>
</div>

<footer>© <?php echo date("Y"); ?> JapanGo｜PHP 全端動態題庫版</footer>

</body>
</html>