<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>المحاضرات | College Hub</title>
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
            <h1>المحاضرات الدراسية</h1>
            <p>شاهد محاضراتك وتابع المحتوى الدراسي</p>
        </section>

        <section class="panel">
            <div class="section-heading">
                <h2>المحاضرات المتاحة</h2>
                <p>جميع المحاضرات الخاصة بالمقررات الدراسية</p>
            </div>

            <div class="lectures-grid">

                <div class="lecture-card">
                    <div class="lecture-icon">🎥</div>
                    <h3>HTML Basics</h3>
                    <p>Web Development</p>
                    <div class="lecture-info">
                        <span>📅 المحاضرة الأولى</span>
                        <span>⏱️ 45 دقيقة</span>
                    </div>
                    <a href="#" class="lecture-btn">مشاهدة المحاضرة</a>
                </div>

                <div class="lecture-card">
                    <div class="lecture-icon">🎥</div>
                    <h3>CSS Fundamentals</h3>
                    <p>Web Development</p>
                    <div class="lecture-info">
                        <span>📅 المحاضرة الثانية</span>
                        <span>⏱️ 50 دقيقة</span>
                    </div>
                    <a href="#" class="lecture-btn">مشاهدة المحاضرة</a>
                </div>

                <div class="lecture-card">
                    <div class="lecture-icon">🎥</div>
                    <h3>JavaScript Introduction</h3>
                    <p>Web Development</p>
                    <div class="lecture-info">
                        <span>📅 المحاضرة الثالثة</span>
                        <span>⏱️ 60 دقيقة</span>
                    </div>
                    <a href="#" class="lecture-btn">مشاهدة المحاضرة</a>
                </div>

                <div class="lecture-card">
                    <div class="lecture-icon">🎥</div>
                    <h3>SQL Basics</h3>
                    <p>Database</p>
                    <div class="lecture-info">
                        <span>📅 المحاضرة الأولى</span>
                        <span>⏱️ 40 دقيقة</span>
                    </div>
                    <a href="#" class="lecture-btn">مشاهدة المحاضرة</a>
                </div>

                <div class="lecture-card">
                    <div class="lecture-icon">🎥</div>
                    <h3>ERD Diagrams</h3>
                    <p>Database</p>
                    <div class="lecture-info">
                        <span>📅 المحاضرة الثانية</span>
                        <span>⏱️ 55 دقيقة</span>
                    </div>
                    <a href="#" class="lecture-btn">مشاهدة المحاضرة</a>
                </div>

                <div class="lecture-card">
                    <div class="lecture-icon">🎥</div>
                    <h3>SDLC</h3>
                    <p>Software Engineering</p>
                    <div class="lecture-info">
                        <span>📅 المحاضرة الأولى</span>
                        <span>⏱️ 50 دقيقة</span>
                    </div>
                    <a href="#" class="lecture-btn">مشاهدة المحاضرة</a>
                </div>

            </div>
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