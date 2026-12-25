<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>الجدول الدراسي | College Hub</title>
    <link rel="stylesheet" href="{{asset('css/Student/style.css')}}">
</head>
<body>

    <header class="topbar">
        <div>
            <h2>College Hub</h2>
            <p>Student Portal</p>
        </div>
        <div class="topbar-info">
            <span>● متصل الآن</span>
            <span>طالب</span>
        </div>
    </header>

    <main class="main">

        <section class="welcome">
            <h1>الجدول الدراسي</h1>
            <p>تابع مواعيد محاضراتك طوال الأسبوع</p>
        </section>

        <section class="panel">
            <div class="section-heading">
                <h2>جدول المحاضرات الأسبوعي</h2>
                <p>مواعيد المحاضرات والقاعات</p>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>اليوم</th>
                            <th>المادة</th>
                            <th>الموعد</th>
                            <th>القاعة</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>السبت</td>
                            <td>Database</td>
                            <td>9:00 - 11:00</td>
                            <td>Room 1</td>
                        </tr>

                        <tr>
                            <td>الأحد</td>
                            <td>Web Development</td>
                            <td>11:00 - 1:00</td>
                            <td>Room 2</td>
                        </tr>

                        <tr>
                            <td>الاثنين</td>
                            <td>Software Engineering</td>
                            <td>9:00 - 11:00</td>
                            <td>Room 3</td>
                        </tr>

                        <tr>
                            <td>الثلاثاء</td>
                            <td>Programming</td>
                            <td>12:00 - 2:00</td>
                            <td>Lab 1</td>
                        </tr>

                        <tr>
                            <td>الأربعاء</td>
                            <td>Internet Technology</td>
                            <td>10:00 - 12:00</td>
                            <td>Room 4</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="panel">
            <h2>ملاحظات الجدول</h2>
            <p>يرجى الحضور قبل موعد المحاضرة بعشر دقائق.</p>
            <p>تأكد من مراجعة الجدول باستمرار لمعرفة أي تغييرات.</p>
        </section>

    </main>

    
    <!-- Bottom Navigation -->
     <nav class="bottom-nav">

        <a href="{{ route('StudentController.lectures') }}">
            <span class="nav-icon">▣</span>
            المحاضرات
        </a>

        <a href="{{ route('StudentController.materials') }}">
            <span class="nav-icon">▤</span>
            الملخصات والمواد
        </a>

        <a href="{{ route('StudentController.courses') }}">
            <span class="nav-icon">▱</span>
            المقررات
        </a>

        <a href="{{ route('StudentController.schedu') }}">
            <span class="nav-icon">▦</span>
            الجدول الدراسي
        </a>

        <a href="{{ route('StudentController.community') }}">
            <span class="nav-icon">☏</span>
            المجتمع والدردشة
        </a>

        <a href="{{ route('StudentController.index') }}" class="active">
            <span class="nav-icon">▦</span>
            الرئيسية
        </a>

    </nav>

</body>
</html>