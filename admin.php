<?php
session_start();

// 2. 資料庫連線設定
$host = "localhost";
$user = "root";
$password = "";
$dbname = "JapanGo";
$port = 3307; 

$conn = mysqli_connect($host, $user, $password, $dbname, $port);
if (!$conn) {
    die("資料庫連線失敗：" . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8mb4");

// --- 💡 後端報告亮點：數據彙整統計 ---
$resUser = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users"));
$totalUsers = $resUser['total'];

$resEvent = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM events"));
$totalEvents = $resEvent['total'];

$resRecord = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM customer_records"));
$totalRecords = $resRecord['total'];

// 統計題庫總數
$resQuiz = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM quiz_questions"));
$totalQuizzes = $resQuiz['total'];

// 3. 抓取會員名單
$userSql = "SELECT username, password, real_name, phone, email FROM users";
$userResult = mysqli_query($conn, $userSql);
$db_users = [];
while ($row = mysqli_fetch_assoc($userResult)) { $db_users[] = $row; }

// 4. 抓取景點活動
$eventSql = "SELECT * FROM events ORDER BY region";
$eventResult = mysqli_query($conn, $eventSql);
$db_events = [];
while ($row = mysqli_fetch_assoc($eventResult)) { $db_events[] = $row; }

// 5. 抓取行程預約紀錄
$recordSql = "SELECT * FROM customer_records ORDER BY created_at DESC";
$recordResult = mysqli_query($conn, $recordSql);
$db_records = [];
if ($recordResult) {
    while ($row = mysqli_fetch_assoc($recordResult)) { 
        $db_records[] = $row; 
    }
}
?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <title>JapanGo 管理系統 - PHP 全端版</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="indexstyle.css">
    <link rel="stylesheet" href="admin.css">
</head>
<body>

<div class="admin-container">
    <button class="logout-btn" onclick="location.href='logout.php'">登出管理系統</button>
    <h1>JapanGo 後台管理中心</h1>

    <div class="dashboard-stats">
        <div class="stat-card">
            <h3>👥 註冊會員總數</h3>
            <p><?php echo $totalUsers; ?></p>
        </div>
        <div class="stat-card">
            <h3>📍 上架景點總數</h3>
            <p><?php echo $totalEvents; ?></p>
        </div>
        <div class="stat-card record">
            <h3>📋 行程預約紀錄</h3>
            <p><?php echo $totalRecords; ?></p>
        </div>
        <div class="stat-card quiz">
            <h3>📝 題庫題目總數</h3>
            <p><?php echo $totalQuizzes; ?></p>
        </div>
    </div>

    <div class="tab-group">
        <div class="tab active" onclick="switchTab('eventTab')">景點活動管理</div>
        <div class="tab" onclick="switchTab('memberTab')">註冊會員名單</div>
        <div class="tab" onclick="switchTab('recordTab')">行程預約管理</div>
        <div class="tab" onclick="switchTab('quizTab')">題庫問答管理</div>
    </div>

    <div id="eventTabContent">
        <div id="adminMap"></div>
        <div class="form-grid">
            <div class="form-group"><label>活動名稱</label><input type="text" id="evTitle"></div>
            <div class="form-group">
                <label>所屬地區</label>
                <select id="evRegion">
                    <option value="北海道">北海道</option>
                    <option value="本州">本州</option>
                    <option value="九州四國">九州・四國</option>
                </select>
            </div>
            <div class="form-group"><label>詳細地點 (📍文字)</label><input type="text" id="evLocation"></div>
            <div class="form-group"><label>圖片路徑</label><input type="text" id="evImg"></div>
            <div class="form-group"><label>緯度 (Lat)</label><input type="text" id="evLat" readonly></div>
            <div class="form-group"><label>經度 (Lng)</label><input type="text" id="evLng" readonly></div>
        </div>
        <div class="form-group"><label>活動描述</label><textarea id="evDesc" rows="3"></textarea></div>
        <div class="btn-group">
            <button class="save-btn" onclick="addEvent()">新增活動景點</button>
            <button class="clear-btn" onclick="clearForm()">清空欄位</button>
        </div>
        <table>
            <thead><tr><th>地區</th><th>活動名稱</th><th>座標</th><th>操作</th></tr></thead>
            <tbody id="eventTableBody"></tbody>
        </table>
    </div>

    <div id="memberTabContent" style="display:none;">
        <h3>👥 註冊會員總覽</h3>
        <table>
            <thead><tr><th>帳號</th><th>密碼</th><th>姓名</th><th>電話</th><th>Email</th><th>操作</th></tr></thead>
            <tbody id="memberTableBody"></tbody>
        </table>
    </div>

    <div id="recordTabContent" style="display:none;">
        <h3>📋 使用者行程預約紀錄</h3>
        <table>
            <thead><tr><th>提交時間</th><th>使用者</th><th>景點數</th><th>詳細行程</th><th>操作</th></tr></thead>
            <tbody id="recordTableBody"></tbody>
        </table>
    </div>

    <div id="quizTabContent" style="display:none;">
        <h3>📝 題庫問答管理</h3>
        <div class="form-grid">
            <div class="form-group">
                <label>題目分類</label>
                <select id="qzCategory">
                    <option value="internal">國內旅遊 (internal)</option>
                    <option value="entry">入境注意 (entry)</option>
                </select>
            </div>
            <div class="form-group"><label>題目內容</label><input type="text" id="qzQuestion"></div>
            <div class="form-group"><label>選項 A</label><input type="text" id="qzOptA"></div>
            <div class="form-group"><label>選項 B</label><input type="text" id="qzOptB"></div>
            <div class="form-group"><label>選項 C</label><input type="text" id="qzOptC"></div>
            <div class="form-group"><label>選項 D</label><input type="text" id="qzOptD"></div>
            <div class="form-group">
                <label>正確答案</label>
                <select id="qzAnswer">
                    <option value="A">A</option><option value="B">B</option>
                    <option value="C">C</option><option value="D">D</option>
                </select>
            </div>
        </div>
        <div class="form-group"><label>答案解析</label><textarea id="qzExpl" rows="2"></textarea></div>
        <div class="btn-group"><button class="save-btn" onclick="addQuiz()">新增題目</button></div>
        <table>
            <thead><tr><th>分類</th><th>題目</th><th>正確答案</th><th>操作</th></tr></thead>
            <tbody id="quizTableBody"></tbody>
        </table>
    </div>
</div>

<script>
    window.dbEvents = <?php echo json_encode($db_events); ?>;
    window.dbUsers = <?php echo json_encode($db_users); ?>;
    window.dbRecords = <?php echo json_encode($db_records); ?>;
</script>
<script src="admin.js"></script>
<script async src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAlfgWwpnHQVHsUmktq5s511cDVHvZcz10&libraries=places&callback=initAdminMap&loading=async"></script>

<div id="editUserModal" class="modal">
    <div class="modal-content">
        <h3>✏️ 修改會員資料</h3>
        <input type="hidden" id="editUsername">
        <div class="form-group"><label>姓名</label><input type="text" id="editRealName"></div>
        <div class="form-group"><label>電話</label><input type="text" id="editPhone"></div>
        <div class="form-group"><label>Email</label><input type="text" id="editEmail"></div>
        <div class="form-group"><label>修改密碼</label><input type="text" id="editPassword"></div>
        <div class="modal-footer">
            <button onclick="saveUserEdit()" class="modal-btn-save">儲存修改</button>
            <button onclick="document.getElementById('editUserModal').style.display='none'" class="modal-btn-cancel">取消</button>
        </div>
    </div>
</div>

</body>
</html>