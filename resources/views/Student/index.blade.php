<!DOCTYPE html>
<html lang="ar">

<head>
    <meta charset="UTF-8">
    <title>الرئيسية | College Hub</title>

     <link rel="stylesheet" href="{{asset('css/Student/style.css')}}">
</head>

<body>

    <!-- Header -->
    <header class="topbar">

        <h2>الرئيسية</h2>

        <div class="top-actions">
            <span class="online"></span>
<div class="role-switcher">
    
    <select id="roleSelect" onchange="if(this.value) {window.location.href=this.value; }" >
        <option value="">طالب / Student</option>

        <option value="{{ route('Doctoer.index') }}">الدكتور/ Doctor</option>

        <option value="{{ route('TeachingAssistantController.index') }}">معيد </option>

        <option value="{{ route('AdminController.index') }}">إدارة / الشؤن</option>
    </select>
</div>

<script src="js/role.js"></script>

            <a class="logout" href="{{ route('StudentController.index') }}">↪</a>
        </div>

    </header>

    <!-- Search -->
    <div class="search">
        <input
            type="search"
            placeholder="ابحث في مساحة العمل..."
        >
    </div>

    <main>

        <!-- welcom -->
        <section class="welcome">

            <div class="date">
            الثلاثاء, 1 ديسمبر2026
            </div>

            <h1>
                مرحباً، Youssef Hazem
            </h1>

            <p>
                برمجة - Software Engineering · طالب
            </p>

        </section>

        <!-- Statistics -->
        <div class="grid">

            <article class="stat">
                <div class="stat-icon">▱</div>
                <span class="label">المقررات المسجلة</span>
                <strong>06</strong>
                <span class="muted">للفصل الحالي</span>
            </article>

            <article class="stat">
                <div class="stat-icon">▷</div>
                <span class="label">محاضرات مكتملة</span>
                <strong>24 / 32</strong>
                <span class="muted">تقدم هذا الأسبوع</span>
            </article>

            <article class="stat">
                <div class="stat-icon">✓</div>
                <span class="label">نسبة الحضور</span>
                <strong>92%</strong>
                <span class="muted">أعلى من المعدل</span>
            </article>

            <article class="stat">
                <div class="stat-icon">▤</div>
                <span class="label">مواد للمراجعة</span>
                <strong>12</strong>
                <span class="muted">ملخص ومحاضرة</span>
            </article>

        </div>

        <!-- Weekly Schedule -->
        <section class="panel" style="margin-top:22px">

            <div class="panel-head">

                <div>
                    <h2>جدولي هذا الأسبوع</h2>
                    <p class="panel-sub">
                        نظرة سريعة على محاضراتك
                    </p>
                </div>

                <a href="{{ route('StudentController.schedu') }}" style="color:#637bc9">
                    عرض الجدول ↖
                </a>

            </div>

            <div class="table-wrap">

                <table class="schedule">

                    <thead>
                        <tr>
                            <th>الوقت</th>
                            <th>الأحد</th>
                            <th>الإثنين</th>
                            <th>الثلاثاء</th>
                        </tr>
                    </thead>

                    <tbody>

                        <tr>
                            <td>08:00 – 09:30</td>

                            <td>
                                <div class="lesson">
                                    هياكل البيانات
                                    <small>ق 204</small>
                                </div>
                            </td>

                            <td>—</td>

                            <td>
                                <div class="lesson">
                                    قواعد البيانات
                                    <small>م 12</small>
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <td>10:00 – 11:30</td>
                            <td>—</td>

                            <td>
                                <div class="lesson">
                                    هندسة البرمجيات
                                    <small>ق 108</small>
                                </div>
                            </td>

                            <td>—</td>
                        </tr>

                        <tr>
                            <td>12:00 – 13:30</td>

                            <td>
                                <div class="lesson">
                                    الرياضيات المتقطعة
                                    <small>ق 221</small>
                                </div>
                            </td>

                            <td>—</td>

                            <td>
                                <div class="lesson">
                                    تصميم واجهات
                                    <small>ق 15</small>
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <td>14:00 – 15:30</td>
                            <td>—</td>

                            <td>
                                <div class="lesson">
                                    مختبر قواعد البيانات
                                    <small>م 301</small>
                                </div>
                            </td>

                            <td>—</td>
                        </tr>

                    </tbody>

                </table>

            </div>

        </section>

        <!-- Next Lecture -->
        <div class="next-card">

            <div>
                <h3>المحاضرة القادمة</h3>

                <p>
                    هياكل البيانات · الأحد · 08:00 ص · القاعة 204
                </p>
            </div>

            <span class="pill">
                بعد ٤٥ دقيقة
            </span>

        </div>

    </main>





    <main class="container">

        <!-- قسم الملخصات والمراجع -->
        <section class="card">

            <div class="section-heading">
                <h2>ملخصات ومراجع مقرراتك</h2>
            </div>

            <div class="resource-list">

                <div class="resource">
                    <div class="file-icon">▤</div>

                    <div class="resource-info">
                        <h3>ملخص هياكل البيانات – الفصل ٣</h3>
                        <p>د. أحمد سالم · ١٢ أكتوبر</p>
                    </div>

                    <div class="file-size">MB 2.4</div>
                    <a href="#" class="download">↓</a>
                </div>

                <div class="resource">
                    <div class="file-icon">▤</div>

                    <div class="resource-info">
                        <h3>مراجعة قواعد البيانات الشاملة</h3>
                        <p>د. نورة الحربي · ١١ أكتوبر</p>
                    </div>

                    <div class="file-size">MB 1.8</div>
                    <a href="#" class="download">↓</a>
                </div>

                <div class="resource">
                    <div class="file-icon">▤</div>

                    <div class="resource-info">
                        <h3>خوارزميات البحث والترتيب</h3>
                        <p>د. خالد العتيبي · ١٠ أكتوبر</p>
                    </div>

                    <div class="file-size">MB 3.1</div>
                    <a href="#" class="download">↓</a>
                </div>

                <div class="resource">
                    <div class="file-icon">▤</div>

                    <div class="resource-info">
                        <h3>ملاحظات هندسة البرمجيات</h3>
                        <p>د. سارة عبدالله · ٨ أكتوبر</p>
                    </div>

                    <div class="file-size">KB 980</div>
                    <a href="#" class="download">↓</a>
                </div>

            </div>
        </section>


        <!-- قسم إعلانات القسم -->
        <section class="card announcements">

            <div class="section-heading">
                <h2>إعلانات القسم</h2>
                <p>مستجدات تهمك</p>
            </div>

            <div class="announcement">

                <div class="notice-icon blue">♧</div>

                <div class="notice-info">
                    <h3>تم تحديث موعد اختبار هياكل البيانات</h3>
                    <p>منذ ساعتين</p>
                </div>

            </div>

            <div class="announcement">

                <div class="notice-icon green">♧</div>

                <div class="notice-info">
                    <h3>فتح التسجيل في ساعات الدعم الأكاديمي</h3>
                    <p>أمس</p>
                </div>

            </div>

        </section>


        <!-- قسم طلباتي -->
        <section class="card requests">

            <div class="requests-header">

                <div>
                    <h2>طلباتي</h2>
                    <p>تابع طلباتك ومساهماتك</p>
                </div>

                <button class="new-request">
                    <span>＋</span>
                    طلب جديد
                </button>

            </div>

            <div class="request-item">

                <span class="status">قيد المراجعة</span>

                <p>إضافة ملخص قواعد البيانات</p>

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