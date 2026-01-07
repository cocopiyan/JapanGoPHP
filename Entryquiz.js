// --- 1. 變數設定 ---
let dbQuiz = [];          // 儲存從資料庫撈回來的題目
let index = 0;            // 目前題號
let isAnswering = false;  // 防止連續點擊的狀態鎖
let score = 0;            // 分數計算

// --- 2. 從 API 抓取題目 ---
async function fetchQuiz() {
    // 💡 自動偵測：如果網址包含 Entryquiz 就抓 entry 分類，否則抓 internal
    const category = window.location.pathname.includes('Entryquiz') ? 'entry' : 'internal';
    
    try {
        const response = await fetch(`api_get_quiz.php?category=${category}`);
        if (!response.ok) throw new Error("API 回傳失敗");
        
        dbQuiz = await response.json();

        if (Array.isArray(dbQuiz) && dbQuiz.length > 0) {
            loadQuiz();
        } else {
            document.getElementById("question").innerText = "⚠️ 題庫準備中，請稍後再試。";
        }
    } catch (error) {
        console.error("Fetch Error:", error);
        document.getElementById("question").innerText = "❌ 無法連接資料庫";
    }
}

// --- 3. 渲染題目 ---
function loadQuiz() {
    if (dbQuiz.length === 0) return;
    
    isAnswering = false; 
    const resultDiv = document.getElementById("result");
    resultDiv.innerText = ""; 
    
    // 取得當前題目
    const currentQ = dbQuiz[index];
    document.getElementById("question").innerText = currentQ.question;
    
    // 清空並重新產生選項按鈕
    const choicesDiv = document.getElementById("choices");
    choicesDiv.innerHTML = "";

    currentQ.options.forEach((text, i) => {
        if (text && text.trim() !== "") {
            const btn = document.createElement("button");
            btn.innerText = text;
            btn.onclick = () => checkAnswer(i);
            choicesDiv.appendChild(btn);
        }
    });
}

// --- 4. 檢查答案 ---
function checkAnswer(choice) {
    if (isAnswering) return; 
    isAnswering = true;

    const currentQ = dbQuiz[index];
    const result = document.getElementById("result");

    if (choice === currentQ.answer) {
        result.innerHTML = "<span style='color:#2ecc71'>✅ 回答正確！</span>";
        score++;
    } else {
        const correctText = currentQ.options[currentQ.answer];
        result.innerHTML = `<span style='color:#e74c3c'>❌ 答錯了！</span><br><small style='color:#666; font-weight:normal;'>正確答案：${correctText}</small>`;
    }

    // 延遲兩秒進入下一題或結束
    setTimeout(() => {
        index++;
        if (index < dbQuiz.length) {
            loadQuiz();
        } else {
            finishQuiz();
        }
    }, 2000);
}

// --- 5. 結束測驗 ---
function finishQuiz() {
    const quizBox = document.querySelector(".quiz-box");
    quizBox.innerHTML = `
        <h2 style="font-size:30px;">🎉 挑戰完成！</h2>
        <div style="font-size:24px; margin: 20px 0; color:#1e90ff; font-weight:bold;">
            最終得分：${score} / ${dbQuiz.length}
        </div>
        <button onclick="location.reload()" style="background:#2ed573; color:white; border:none; padding:15px 30px; border-radius:10px; cursor:pointer; font-size:18px;">
            再玩一次
        </button>
        <button onclick="location.href='index.php'" style="background:#1e90ff; color:white; border:none; padding:15px 30px; border-radius:10px; cursor:pointer; font-size:18px; margin-left:10px;">
            回首頁
        </button>
    `;
}

// 啟動程式
fetchQuiz();