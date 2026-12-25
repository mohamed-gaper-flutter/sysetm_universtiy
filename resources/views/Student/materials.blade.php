<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الملخصات والمواد | College Hub</title>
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
        
            <h1>الملخصات والمواد الدراسية</h1>
            <p>طالب - Engineerimg-برمجة </p>
        </section>

        <section class="panel">
            <div class="section-heading">
                <h2>المواد المتاحة</h2>
                <p>اختر المادة لعرض ملفاتها وملخصاتها</p>
            </div>

            <div class="materials-grid">

                <div class="material-card">
                    <div class="material-icon">🌐</div>
                    <h3>Web Development</h3>
                    <p>تطوير الويب</p>
                    <div class="material-details">
                        <span>📄 ملخص HTML</span>
                        <span>📄 ملخص CSS</span>
                        <span>📄 ملخص JavaScript</span>
                    </div>
                    <a href="#" class="material-btn">عرض الملفات</a>
                </div>

                <div class="material-card">
                    <div class="material-icon">🗄️</div>
                    <h3>Database</h3>
                    <p>قواعد البيانات</p>
                    <div class="material-details">
                        <span>📄 ملخص SQL</span>
                        <span>📄 شرح ERD</span>
                        <span>📄 أسئلة المراجعة</span>
                    </div>
                    <a href="#" class="material-btn">عرض الملفات</a>
                </div>

                <div class="material-card">
                    <div class="material-icon">⚙️</div>
                    <h3>Software Engineering</h3>
                    <p>هندسة البرمجيات</p>
                    <div class="material-details">
                        <span>📄 ملخص المادة</span>
                        <span>📄 شرح SDLC</span>
                        <span>📄 أسئلة الامتحان</span>
                    </div>
                    <a href="#" class="material-btn">عرض الملفات</a>
                </div>

                <div class="material-card">
                    <div class="material-icon">💻</div>
                    <h3>Programming</h3>
                    <p>البرمجة</p>
                    <div class="material-details">
                        <span>📄 أساسيات البرمجة</span>
                        <span>📄 شرح Functions</span>
                        <span>📄 تدريبات عملية</span>
                    </div>
                    <a href="#" class="material-btn">عرض الملفات</a>
                </div>

                <div class="material-card">
                    <div class="material-icon">📡</div>
                    <h3>Internet Technology</h3>
                    <p>تكنولوجيا الإنترنت</p>
                    <div class="material-details">
                        <span>📄 ملخص المادة</span>
                        <span>📄 أسئلة اختيارية</span>
                        <span>📄 مراجعة نهائية</span>
                    </div>
                    <a href="#" class="material-btn">عرض الملفات</a>
                </div>

                <div class="material-card">
                    <div class="material-icon">📊</div>
                    <h3>Data Analysis</h3>
                    <p>تحليل البيانات</p>
                    <div class="material-details">
                        <span>📄 أساسيات التحليل</span>
                        <span>📄 أمثلة عملية</span>
                        <span>📄 مراجعة المادة</span>
                    </div>
                    <a href="#" class="material-btn">عرض الملفات</a>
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