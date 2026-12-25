<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>College Hub - صفحة المعيد</title>

<style>
* {
    box-sizing: border-box;
}

body {
    font-family: Tahoma, Arial;
    background: #f5f5f5;
    margin: 0;
}

header {
    background: #263b5e;
    color: white;
    padding: 18px 25px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
}

header h2 {
    margin: 0;
}

.navbar {
    display: flex;
    gap: 18px;
    flex-wrap: wrap;
}

.navbar a {
    color: white;
    text-decoration: none;
    font-size: 14px;
}

.navbar a:hover {
    color: #b9d5ff;
}

.notification {
    font-size: 25px;
}

.container {
    width: 90%;
    margin: 25px auto;
}

.welcome {
    background: white;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 20px;
}

.welcome h2 {
    color: #263b5e;
}

.cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 15px;
    margin-bottom: 25px;
}

.stat {
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 5px #ddd;
}

.stat h3 {
    color: #263b5e;
}

.section {
    background: white;
    padding: 20px;
    margin-bottom: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 5px #ddd;
    scroll-margin-top: 20px;
}

.section h3 {
    color: #263b5e;
    margin-top: 0;
}

input, textarea {
    width: 100%;
    padding: 12px;
    margin: 8px 0;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-family: Tahoma;
}

textarea {
    resize: vertical;
    min-height: 90px;
}

button {
    background: #263b5e;
    color: white;
    border: none;
    padding: 11px 18px;
    border-radius: 6px;
    cursor: pointer;
    font-family: Tahoma;
}

button:hover {
    background: #395780;
}

.delete {
    background: #c0392b;
    margin-top: 10px;
}

.item {
    background: #f5f7fa;
    padding: 15px;
    margin-top: 12px;
    border-radius: 8px;
    border-right: 4px solid #263b5e;
}

.item h4 {
    color: #263b5e;
    margin-top: 0;
}

.item p {
    line-height: 1.8;
    color: #555;
    white-space: pre-wrap;
}

.empty {
    color: #888;
}

html {
    scroll-behavior: smooth;
}

@media (max-width: 650px) {
    header {
        flex-direction: column;
        align-items: flex-start;
    }

    .navbar {
        gap: 12px;
    }
}
</style>
</head>

<body>

<header>
    <h2>College Hub</h2>

    <nav class="navbar">
        <a href="#home">الرئيسية</a>
        <a href="#personal">البيانات الشخصية</a>
        <a href="#courses">المقررات</a>
        <a href="#lectures">المحاضرات</a>
        <a href="#students">الطلاب</a>
        <a href="#announcements">الإعلانات</a>
    </nav>

    <span class="notification">🔔</span>
</header>

<div class="container">

    
    <div class="welcome" id="home">
        <h2>مرحباً بك في صفحة المعيد</h2>
        <p>من خلال هذه الصفحة يمكنك إدارة مهامك الأكاديمية.</p>
    </div>

    
    <div class="cards">

        <div class="stat">
            <h3>📢 الإعلانات</h3>
            <p id="announcementCount">0</p>
        </div>

        <div class="stat">
            <h3>📚 المحاضرات</h3>
            <p id="lectureCount">0</p>
        </div>

        <div class="stat">
            <h3>👨‍🎓 الطلاب</h3>
            <p>متابعة الطلاب</p>
        </div>

    </div>

    
    <div class="section" id="personal">
        <h3>البيانات الشخصية</h3>
        <p>اسم المعيد: ........................</p>
        <p>القسم: تكنولوجيا المعلومات</p>
    </div>

    
    <div class="section" id="courses">
        <h3>المقررات الدراسية</h3>
        <p>عرض ومتابعة المقررات الدراسية.</p>
        <ul>
            <li>برمجة قواعد البيانات</li>
            <li>تطوير الويب</li>
            <li>مقدمة في هندسة البرمجيات</li>
        </ul>
    </div>

    
    <div class="section" id="lectures">
        <h3>إدارة المحاضرات</h3>

        <input type="text" id="lectureName"
        placeholder="اسم المحاضرة أو المادة">

        <input type="date" id="lectureDate">

        <input type="time" id="lectureTime">

        <input type="text" id="lecturePlace"
        placeholder="مكان المحاضرة">

        <button onclick="addLecture()">إضافة محاضرة</button>

        <div id="lectureList">
            <p class="empty">لا توجد محاضرات حتى الآن.</p>
        </div>
    </div>

    <div class="section" id="students">
        <h3>الطلاب</h3>
        <p>يمكنك متابعة بيانات الطلاب والحضور من هنا.</p>
    </div>

    <div class="section" id="announcements">
        <h3>إدارة الإعلانات</h3>

        <input type="text" id="announcementTitle"
        placeholder="عنوان الإعلان">

        <textarea id="announcementText"
        placeholder="اكتب تفاصيل الإعلان هنا"></textarea>

        <button onclick="addAnnouncement()">نشر الإعلان</button>

        <div id="announcementList">
            <p class="empty">لا توجد إعلانات حتى الآن.</p>
        </div>
    </div>

</div>

<script>


let announcements = [];

function addAnnouncement() {

    let title = document.getElementById("announcementTitle").value.trim();

    let text = document.getElementById("announcementText").value.trim();

    if (title === "" || text === "") {
        alert("من فضلك اكتب عنوان الإعلان والتفاصيل");
        return;
    }

    announcements.push({
        title: title,
        text: text
    });

    document.getElementById("announcementTitle").value = "";
    document.getElementById("announcementText").value = "";

    showAnnouncements();
}

function showAnnouncements() {

    let list = document.getElementById("announcementList");

    list.innerHTML = "";

    announcements.forEach(function(item, index) {

        let div = document.createElement("div");
        div.className = "item";

        let title = document.createElement("h4");
        title.textContent = item.title;

        let text = document.createElement("p");
        text.textContent = item.text;

        let button = document.createElement("button");
        button.className = "delete";
        button.textContent = "حذف الإعلان";

        button.onclick = function() {
            announcements.splice(index, 1);
            showAnnouncements();
        };

        div.append(title, text, button);
        list.appendChild(div);
    });

    if (announcements.length === 0) {
        list.innerHTML = '<p class="empty">لا توجد إعلانات حتى الآن.</p>';
    }

    document.getElementById("announcementCount").textContent =
    announcements.length;
}


let lectures = [];

function addLecture() {

    let name = document.getElementById("lectureName").value.trim();

    let date = document.getElementById("lectureDate").value;

    let time = document.getElementById("lectureTime").value;

    let place = document.getElementById("lecturePlace").value.trim();

    if (name === "" || date === "" || time === "" || place === "") {
        alert("من فضلك أكمل جميع بيانات المحاضرة");
        return;
    }

    lectures.push({
        name: name,
        date: date,
        time: time,
        place: place
    });

    document.getElementById("lectureName").value = "";
    document.getElementById("lectureDate").value = "";
    document.getElementById("lectureTime").value = "";
    document.getElementById("lecturePlace").value = "";

    showLectures();
}

function showLectures() {

    let list = document.getElementById("lectureList");

    list.innerHTML = "";

    lectures.forEach(function(item, index) {

        let div = document.createElement("div");
        div.className = "item";

        let title = document.createElement("h4");
        title.textContent = item.name;

        let details = document.createElement("p");
        details.textContent =
        "التاريخ: " + item.date +
        "\nالوقت: " + item.time +
        "\nالمكان: " + item.place;

        let button = document.createElement("button");
        button.className = "delete";
        button.textContent = "حذف المحاضرة";

        button.onclick = function() {
            lectures.splice(index, 1);
            showLectures();
        };

        div.append(title, details, button);
        list.appendChild(div);
    });

    if (lectures.length === 0) {
        list.innerHTML = '<p class="empty">لا توجد محاضرات حتى الآن.</p>';
    }

    document.getElementById("lectureCount").textContent =
    lectures.length;
}

</script>

</body>
</html>