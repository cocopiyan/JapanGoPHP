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
    <title>JapanGo｜日本國內 Q&A</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="indexstyle.css">
    <link rel="stylesheet" href="quiz.css">
    <style>
        /* 頁面專屬微調 */
        body { background: #f0f4f8; }
        .member-hint {
            background: #eef7ff;
            color: #007bff;
            text-align: center;
            padding: 10px;
            font-size: 14px;
            font-weight: bold;
            border-bottom: 1px solid #d0e8ff;
        }
        /* 讓題目盒更顯眼 */
        .quiz-box {
            max-width: 600px;
            margin: 50px auto;
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            text-align: center;
        }
        #question {
            font-size: 22px;
            color: #2c3e50;
            margin-bottom: 30px;
            min-height: 60px;
        }
        #choices button {
            display: block;
            width: 100%;
            padding: 15px;
            margin-bottom: 12px;
            border: 2px solid #eee;
            background: white;
            border-radius: 12px;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.2s;
        }
        #choices button:hover {
            border-color: #1e90ff;
            background: #f0f7ff;
            transform: translateY(-2px);
        }
        .result {
            margin-top: 20px;
            font-weight: bold;
            font-size: 18px;
            min-height: 50px;
        }
    </style>
</head>

<body>

<?php if ($isLoggedIn): ?>
    <div class="member-hint">
        💡 <?php echo htmlspecialchars($userName); ?>，準備好挑戰日本文化知識了嗎？
    </div>
<?php endif; ?>

<header>
    <h1>日本國內旅遊 Q&A</h1>
    <p>測試你對日本生活文化的了解</p>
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
        <h2 id="question">載入題目中...</h2>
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
    // 導航函式
    function goTo(page) {
        window.location.href = page;
    }

    // 💡 報告亮點：確保頁面載入後自動開始 fetch 資料庫題目
    window.onload = () => {
        if (typeof fetchQuiz === 'function') {
            fetchQuiz(); 
        }
    };
</script>

</body>
</html>