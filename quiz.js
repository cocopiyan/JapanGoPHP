// 統一導航函式
function goTo(page) {
    const target = page.replace('.html', '.php');
    window.location.href = target;
}

let dbQuiz = [];
let index = 0;
let isAnswering = false;

async function fetchQuiz() {
    const category = window.location.pathname.includes('Entryquiz') ? 'entry' : 'internal';

    try {
        const response = await fetch(`api_get_quiz.php?category=${category}`);
        
        // 💡 強化檢查：確保回應是 ok 的
        if (!response.ok) throw new Error("網路回應失敗");
        
        dbQuiz = await response.json();

        // 💡 檢查 dbQuiz 是否真的是陣列
        if (Array.isArray(dbQuiz) && dbQuiz.length > 0) {
            loadQuiz();
        } else {
            document.getElementById("question").innerText = "⚠️ 目前題庫暫無資料。";
        }
    } catch (error) {
        console.error("無法取得題庫:", error);
        document.getElementById("question").innerText = "❌ 無法連接至題庫伺服器";
    }
}

function loadQuiz() {
    if (dbQuiz.length === 0) return;

    isAnswering = false;
    const resultDiv = document.getElementById("result");
    resultDiv.innerText = ""; // 清空文字
    resultDiv.style.color = ""; // 清空顏色樣式

    const currentQ = dbQuiz[index];
    document.getElementById("question").innerText = currentQ.question;
    
    const choicesDiv = document.getElementById("choices");
    choicesDiv.innerHTML = "";

    // 💡 強化檢查：確保 options 存在且只顯示有文字的按鈕
    if (currentQ.options && Array.isArray(currentQ.options)) {
        currentQ.options.forEach((text, i) => {
            if (text && text.trim() !== "") { // 確保選項不為空
                const btn = document.createElement("button");
                btn.innerText = text;
                btn.onclick = () => checkAnswer(i);
                choicesDiv.appendChild(btn);
            }
        });
    }
}

function checkAnswer(choice) {
    if (isAnswering) return; 
    isAnswering = true;

    const currentQ = dbQuiz[index];
    const result = document.getElementById("result");

    if (choice === currentQ.answer) {
        result.innerText = "✅ 回答正確！";
        result.style.color = "#2ecc71";
    } else {
        // 💡 顯示正確答案的文字，這對使用者體驗非常有幫助
        const correctText = currentQ.options[currentQ.answer];
        result.innerHTML = `❌ 答錯了！<br><small style="color:#666; font-weight:normal;">正確答案：${correctText}</small>`;
        result.style.color = "#e74c3c";
    }

    setTimeout(() => {
        index = (index + 1) % dbQuiz.length;
        loadQuiz();
    }, 2000); 
}

// 執行
fetchQuiz();