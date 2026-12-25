<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>المقررات الدراسية | College Hub</title>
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
            <h1>المقررات الدراسية</h1>
            <p>تابع جميع المواد الدراسية الخاصة بك</p>
        </section>

        <section class="panel">
            <div class="section-heading">
                <h2>مواد الفصل الدراسي</h2>
                <p>المقررات المسجلة لهذا الفصل</p>
            </div>

            <div class="courses-grid">

                <div class="course-card">
                    <div class="course-icon">💻</div>
                    <h3>Web Development</h3>
                    <p>تطوير الويب</p>
                    <div class="course-info">
                        <span>المحاضر: دكتور أحمد</span>
                        <span>عدد المحاضرات: 12</span>
                    </div>
                    <a href="{{ route('StudentController.lectures') }}" class="course-btn">
                        عرض المحاضرات
                    </a>
                </div>

                <div class="course-card">
                    <div class="course-icon">🗄️</div>
                    <h3>Database</h3>
                    <p>قواعد البيانات</p>
                    <div class="course-info">
                        <span>المحاضر: دكتور محمد</span>
                        <span>عدد المحاضرات: 10</span>
                    </div>
                    <a href="{{ route('StudentController.lectures') }}" class="course-btn">
                        عرض المحاضرات
                    </a>
                </div>

                <div class="course-card">
                    <div class="course-icon">⚙️</div>
                    <h3>Software Engineering</h3>
                    <p>هندسة البرمجيات</p>
                    <div class="course-info">
                        <span>المحاضر: دكتور محمود</span>
                        <span>عدد المحاضرات: 8</span>
                    </div>
                    <a href="{{ route('StudentController.lectures') }}" class="course-btn">
                        عرض المحاضرات
                    </a>
                </div>

                <div class="course-card">
                    <div class="course-icon">👨‍💻</div>
                    <h3>Programming</h3>
                    <p>البرمجة</p>
                    <div class="course-info">
                        <span>المحاضر: دكتور علي</span>
                        <span>عدد المحاضرات: 9</span>
                    </div>
                    <a href="{{ route('StudentController.lectures') }}" class="course-btn">
                        عرض المحاضرات
                    </a>
                </div>

                <div class="course-card">
                    <div class="course-icon">🌐</div>
                    <h3>Internet Technology</h3>
                    <p>تكنولوجيا الإنترنت</p>
                    <div class="course-info">
                        <span>المحاضر: دكتور خالد</span>
                        <span>عدد المحاضرات: 7</span>
                    </div>
                    <a href="{{ route('StudentController.lectures') }}" class="course-btn">
                        عرض المحاضرات
                    </a>
                </div>

                <div class="course-card">
                    <div class="course-icon">📊</div>
                    <h3>Data Analysis</h3>
                    <p>تحليل البيانات</p>
                    <div class="course-info">
                        <span>المحاضر: دكتور إبراهيم</span>
                        <span>عدد المحاضرات: 6</span>
                    </div>
                    <a href="{{ route('StudentController.lectures') }}" class="course-btn">
                        عرض المحاضرات
                    </a>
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