/**
 * JapanGo Admin System - Main JavaScript
 */

// --- 安全檢查 ---
if (typeof window.dbEvents === 'undefined') {
    alert("連線異常或權限不足，請重新登入！");
    location.href = "index.php";
}

let adminMap;
let adminMarker;

// --- 1. 初始化管理員地圖 ---
function initAdminMap() {
    adminMap = new google.maps.Map(document.getElementById("adminMap"), {
        center: { lat: 36.2048, lng: 138.2529 },
        zoom: 5,
    });

    adminMap.addListener("click", (e) => {
        const lat = e.latLng.lat().toFixed(6);
        const lng = e.latLng.lng().toFixed(6);
        document.getElementById("evLat").value = lat;
        document.getElementById("evLng").value = lng;

        if (adminMarker) adminMarker.setMap(null);
        adminMarker = new google.maps.Marker({
            position: e.latLng,
            map: adminMap,
            animation: google.maps.Animation.DROP
        });
    });

    renderAdminEvents(window.dbEvents);
    renderMemberList(window.dbUsers);
}

// --- 2. 切換標籤頁 ---
window.switchTab = function(tabName, evt) {
    // 切換 Active 樣式
    document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
    if (evt) {
        evt.currentTarget.classList.add('active');
    }

    // 切換內容顯示
    const tabs = ['eventTab', 'memberTab', 'recordTab', 'quizTab'];
    tabs.forEach(id => {
        const content = document.getElementById(id + 'Content');
        if (content) content.style.display = 'none';
    });

    const target = document.getElementById(tabName + 'Content');
    if (target) {
        target.style.display = 'block';
        // 觸發特定分頁的渲染
        if (tabName === 'recordTab') renderCustomerRecords();
        if (tabName === 'quizTab') renderQuizList();
    }
}

// --- 3. 景點管理 ---
window.addEvent = async function() {
    const title = document.getElementById("evTitle").value;
    const region = document.getElementById("evRegion").value;
    const locationName = document.getElementById("evLocation").value;
    const lat = document.getElementById("evLat").value;
    const lng = document.getElementById("evLng").value;
    const desc = document.getElementById("evDesc").value;
    const img = document.getElementById("evImg").value;

    if (!title || !lat || !lng) { alert("請填寫活動名稱並在地圖上選取位置！"); return; }

    const formData = new FormData();
    formData.append('title', title);
    formData.append('region', region);
    formData.append('location', locationName);
    formData.append('lat', lat);
    formData.append('lng', lng);
    formData.append('desc_text', desc);
    formData.append('img', img);

    try {
        const response = await fetch('api_add_event.php', { method: 'POST', body: formData });
        const result = await response.json();
        if (result.success) {
            alert("景點新增成功！");
            location.reload(); 
        } else { alert("新增失敗：" + result.message); }
    } catch (e) { alert("API 連線失敗"); }
}

function renderAdminEvents(events) {
    const tbody = document.getElementById("eventTableBody");
    if (!tbody) return;
    tbody.innerHTML = events.map((e) => `
        <tr>
            <td>${e.region}</td>
            <td>${e.title}</td>
            <td>${e.lat}, ${e.lng}</td>
            <td><span class="delete-link" onclick="deleteEvent(${e.id})">刪除</span></td>
        </tr>
    `).join('');
}

window.deleteEvent = async function(eventId) {
    if (!confirm("確定要刪除此景點嗎？")) return;
    try {
        const response = await fetch(`api_delete_event.php?id=${eventId}`);
        const result = await response.json();
        if (result.success) location.reload();
    } catch (e) { alert("刪除失敗"); }
}

// --- 4. 會員與紀錄管理 ---
function renderMemberList(users) {
    const tbody = document.getElementById("memberTableBody");
    if (!tbody) return;
    tbody.innerHTML = users.map((u) => `
        <tr>
            <td>${u.username}</td>
            <td style="font-family: monospace; color: #999;">******</td>
            <td>${u.real_name}</td>
            <td>${u.phone}</td>
            <td>${u.email}</td>
            <td>
                <span class="edit-link" style="color:blue; cursor:pointer;" 
                      onclick="openEditUser('${u.username}', '${u.real_name}', '${u.phone}', '${u.email}', '${u.password}')">修改</span>
            </td>
        </tr>
    `).join('');
}

window.openEditUser = function(username, realName, phone, email, password) {
    document.getElementById('editUsername').value = username;
    document.getElementById('editRealName').value = realName;
    document.getElementById('editPhone').value = phone;
    document.getElementById('editEmail').value = email;
    document.getElementById('editPassword').value = password || ''; 
    document.getElementById('editUserModal').style.display = 'block';
};

window.saveUserEdit = async function() {
    const formData = new FormData();
    formData.append('username', document.getElementById('editUsername').value);
    formData.append('real_name', document.getElementById('editRealName').value);
    formData.append('phone', document.getElementById('editPhone').value);
    formData.append('email', document.getElementById('editEmail').value);
    formData.append('password', document.getElementById('editPassword').value);

    try {
        const response = await fetch('api_update_user.php', { method: 'POST', body: formData });
        const result = await response.json();
        if (result.success) {
            alert('會員資料已成功更新！');
            location.reload();
        } else { alert('更新失敗：' + result.message); }
    } catch (e) { alert('連線 API 失敗'); }
};

function renderCustomerRecords() {
    const tbody = document.getElementById("recordTableBody");
    if (!tbody) return;
    const records = window.dbRecords || [];
    if (records.length === 0) {
        tbody.innerHTML = '<tr><td colspan="5" style="text-align:center;">目前尚無紀錄</td></tr>';
        return;
    }
    tbody.innerHTML = records.map((r) => {
        let itineraryText = "";
        try {
            const items = JSON.parse(r.itinerary_json);
            itineraryText = items.map(i => i.name).join(' → ');
        } catch(e) { itineraryText = "資料解析錯誤"; }
        return `
            <tr>
                <td>${r.created_at}</td>
                <td>${r.user_name}</td>
                <td>${r.total_stops}</td>
                <td style="font-size:12px; color:#666;">${itineraryText}</td>
                <td><span class="delete-link" onclick="deleteRecord(${r.id})">刪除</span></td>
            </tr>
        `;
    }).join('');
}

window.deleteRecord = async function(id) {
    if (!confirm("確定要刪除這筆行程預約紀錄嗎？")) return;
    try {
        const response = await fetch(`api_delete_record.php?id=${id}`);
        const result = await response.json();
        if (result.success) { alert("紀錄已刪除"); location.reload(); }
    } catch (e) { alert("連線伺服器失敗"); }
};

// --- 5. 題庫管理功能 ---
window.renderQuizList = async function() {
    try {
        // 💡 指向新的後台專用 API，並要求 'all' 全部資料
        const response = await fetch('api_get_quiz_admin.php?category=all');
        const data = await response.json();
        const tbody = document.getElementById("quizTableBody");
        if (!tbody) return;

        if (!data || data.length === 0) {
            tbody.innerHTML = '<tr><td colspan="4" style="text-align:center;">目前題庫尚無資料</td></tr>';
            return;
        }

        tbody.innerHTML = data.map(q => `
            <tr>
                <td>${q.category === 'entry' ? '入境注意' : '國內旅遊'}</td>
                <td>${q.question}</td>
                <td><strong style="color:#1976d2;">${q.answer}</strong></td>
                <td><span class="delete-link" onclick="deleteQuiz(${q.id})">刪除</span></td>
            </tr>
        `).join('');
    } catch (e) { 
        console.error("抓取題庫失敗", e); 
        document.getElementById("quizTableBody").innerHTML = '<tr><td colspan="4">載入失敗，請檢查 API</td></tr>';
    }
}

window.addQuiz = async function() {
    const question = document.getElementById('qzQuestion').value;
    const optA = document.getElementById('qzOptA').value;
    if (!question || !optA) { alert("請填寫題目與選項內容"); return; }

    const formData = new FormData();
    formData.append('action', 'add');
    formData.append('category', document.getElementById('qzCategory').value);
    formData.append('question', question);
    formData.append('option_a', optA);
    formData.append('option_b', document.getElementById('qzOptB').value);
    formData.append('option_c', document.getElementById('qzOptC').value);
    formData.append('option_d', document.getElementById('qzOptD').value);
    formData.append('answer', document.getElementById('qzAnswer').value);
    formData.append('explanation', document.getElementById('qzExpl').value);

    try {
        const res = await fetch('api_manage_quiz.php', { method: 'POST', body: formData });
        const result = await res.json();
        if (result.success) {
            alert("題目新增成功！");
            location.reload();
        } else { alert("新增失敗：" + result.message); }
    } catch (e) { alert("連線 API 失敗"); }
};

window.deleteQuiz = async function(id) {
    if (!confirm("確定要刪除此題目嗎？")) return;
    const formData = new FormData();
    formData.append('action', 'delete');
    formData.append('id', id);

    try {
        const res = await fetch('api_manage_quiz.php', { method: 'POST', body: formData });
        const result = await res.json();
        if (result.success) location.reload();
        else alert("刪除失敗");
    } catch (e) { alert("連線 API 失敗"); }
};

window.clearForm = function() {
    ["evTitle", "evLocation", "evImg", "evLat", "evLng", "evDesc"].forEach(id => {
        document.getElementById(id).value = "";
    });
}