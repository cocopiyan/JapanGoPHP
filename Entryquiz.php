<?php
// 1. 啟動 Session
session_start();

// 2. 判斷登入狀態
$isLoggedIn = isset($_SESSION['user_id']);
$userName = $isLoggedIn ? $_SESSION['real_name'] : '';
?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <title>JapanGo｜日本入境海關 Q&A</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <link rel="stylesheet" href="indexstyle.css">
    <link rel="stylesheet" href="quiz.css">
    
    <style>
        /* 針對入境頁面做一點色彩區隔 (可選：改為深紅或橘色系) */
        header {
            background: linear-gradient(135deg, #d32f2f, #ff5252); /* 入境用紅色系，國內用藍色系 */
        }
        .quiz-user-info {
            background: #fff5f5;
            color: #d32f2f;
            text-align: center;
            padding: 10px;
            font-weight: bold;
            font-size: 14px;
            border-bottom: 1px solid #ffebee;
        }
        #question::after {
            background: #d32f2f; /* 裝飾線也同步變紅 */
        }
        #choices button:hover {
            background: #d32f2f;
            border-color: #d32f2f;
            box-shadow: 0 10px 20px rgba(211, 47, 47, 0.2);
        }
    </style>
</head>

<body>

<?php if ($isLoggedIn): ?>
    <div class="quiz-user-info">
        🎮 加油，<?php echo htmlspecialchars($userName); ?>！挑戰看看你能拿幾分？
    </div>
<?php endif; ?>

<header>
    <h1>日本入境海關 Q&A</h1>
    <p>出海關前一定要知道的小知識</p>
</header>

<nav class="navbar">
    <ul>
        <li onclick="goTo('index.php')">首頁</li>
        <li onclick="goTo('customs.php')">入境注意</li>
        <li onclick="goTo('internal.php')">國內注意</li>
        <li onclick="goTo('Entryquiz.php')">入境 Q&A</li>
        <li onclick="goTo('quiz.php')">國內 Q&A</li>
        <li onclick="goTo('japanese.php')">日文學習</li>
    </ul>
</nav>

<div class="container">
    <div class="quiz-box">
        <h2 id="question">載入入境題庫中...</h2>
        
        <div id="choices">
            </div>

        <div class="result" id="result"></div>
    </div>
</div>

<footer>
    © <?php echo date("Y"); ?> JapanGo｜日本旅遊全端專題
</footer>

<script src="quiz.js"></script>
<script>
    function goTo(page) {
        window.location.href = page;
    }

    // 頁面載入後自動執行 quiz.js 裡的 fetchQuiz()
    window.onload = () => {
        if (typeof fetchQuiz === 'function') {
            fetchQuiz();
        }
    };
</script>

</body>
</html>