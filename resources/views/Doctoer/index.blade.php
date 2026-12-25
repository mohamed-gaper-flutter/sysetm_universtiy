<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College Hub</title>

    <link rel="stylesheet" href="{{ asset('css/Doctoer/style.css') }}">
     {{-- <link rel="stylesheet" href="../fontawesome-free-7.1.0-web/css/all.min.css"> --}}
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body>

<div class="dashboard">

    <!-- القائمة الجانبية -->
    <aside class="sidebar">

        <div class="logo">
            <span>College Hub</span>
            <i class="fa-solid fa-graduation-cap"></i>
        </div>

        <p class="sidebar-title">مساحةالعمل </p>
        <ul class="menu">

            <li class="active">
                <i class="fa-solid fa-grip"></i>
                <span>الرئيسية</span>
            </li>

            <li>
                <i class="fa-regular fa-comments"></i>
                <span>المجتمع والمنتدى</span>
            </li>

            <li>
                <i class="fa-solid fa-book-open"></i>
                <span>مقرراتي</span>
            </li>

            <li>
                <i class="fa-regular fa-file-lines"></i>
                <span>المواد والمحاضرات</span>
            </li>

            <li>
                <i class="fa-regular fa-clipboard"></i>
                <span>الواجبات</span>
            </li>

            <li>
                <i class="fa-solid fa-bullhorn"></i>
                <span>الإعلانات</span>
            </li>

        </ul>

        <div class="sidebar-bottom">
            <i class="fa-solid fa-sliders"></i>
            <span>  مساحة معاينه</span>
        </div>

    </aside>


    <!-- الصفحة الرئيسية -->
    <main class="main-content">

        <!-- الشريط العلوي -->
        <header class="navbar">

            <div class="navbar-right">

                <div class="page-title">
                    <small>بوابة College Hub</small>
                    <h3>الرئيسية</h3>
                </div>
            <div class="search">
       <input type="text" placeholder="ابحث عن مساحة العمل">
       <i class="fa-solid fa-magnifying-glass"></i>
            </div>
            <div class="navbar-left">

    <i class="fa-regular fa-bell"></i>

    <span>تجربة دور</span>

    <span>مدرس / دكتور</span>

    <i class="fa-solid fa-chevron-down"></i>

    </div>
        </header>


        <!-- الترحيب والبيانات -->
        <section class="welcome">

            <div class="student-info">

                <small>الثلاثاء، 17 نوفمبر 2026</small>

                <h1>مرحباً، Alaa</h1>

                <p>
                    برمجة - Software Engineering
                    <span>مدرس / دكتور</span>
                </p>

            </div>

            <div class="semester">

                <p>الفصل الدراسي الأول</p>

                <small>العام الجامعي 2026 - 2027</small>

            </div>

        </section>


        <!-- كروت الإحصائيات -->
        <section class="statistics">

            <div class="stat-card">

                <i class="fa-solid fa-book-open blue"></i>

                <p>مقررات هذا الفصل</p>

                <h2>04</h2>

                <small>مقررات مسجلة</small>

            </div>


            <div class="stat-card">

                <i class="fa-solid fa-graduation-cap green"></i>

                <p>طلاب مسجلون</p>

                <h2>128</h2>

                <small>عبر جميع الشعب</small>

            </div>


            <div class="stat-card">

                <i class="fa-regular fa-file-lines purple"></i>

                <p>مواد منشورة</p>

                <h2>02</h2>

                <small>PDF ومحاضرات</small>

            </div>


            <div class="stat-card">

                <i class="fa-regular fa-clipboard orange"></i>

                <p>واجبات متاحة</p>

                <h2>02</h2>

                <small>تحتاج متابعة</small>

            </div>

        </section>


        <!-- النشاط والإعلانات -->
        <section class="middle-section">


            <!-- نشاط المقرر -->
            <div class="panel activity">

                <div class="panel-heading">
                    <h3>نشاط المقرر</h3>
                    <p>أحدث الأنشطة التي شاركتها</p>
                </div>


                <div class="activity-row">

                    <div class="activity-text">
                        <h4>مراجعة الفصل الرابع</h4>
                        <small>ملف البيانات - اليوم 09:20 ص</small>
                    </div>

                    <i class="fa-regular fa-file-lines red"></i>

                </div>


                <div class="activity-row">

                    <div class="activity-text">
                        <h4>شرح القوائم المرتبطة</h4>
                        <small>ملف البيانات - أمس 02:10 م</small>
                    </div>

                    <i class="fa-regular fa-file-lines red"></i>

                </div>

            </div>


            <!-- إعلانات المقرر -->
            <div class="panel announcements">

                <div class="panel-heading">
                    <h3>إعلانات المقرر</h3>
                    <p>آخر ما شاركته مع الطلاب</p>
                </div>


                <div class="announcement-row">

                    <div class="announcement-text">

                        <h4>
                            موعد الساعات المكتبية يوم الثلاثاء الساعة 12 ظهراً
                        </h4>

                        <small>منذ يوم واحد</small>

                    </div>

                    

                </div>

            </div>

        </section>


        <!-- آخر الصفحة: الإجراءات -->
        <section class="actions">


            <!-- إضافة مادة -->
          <div class="action-card">

    <i class="fa-regular fa-file-circle-plus action-blue"></i>

    <div class="action-content">
        <h3>إضافة مادة</h3>
        <p>ملف PDF أو شرح مرئي</p>
    </div>

    <i class="fa-solid fa-arrow-up-left-from-circle arrow"></i>

   </div>


            <!-- نشر واجب -->
            <div class="action-card">

    <i class="fa-regular fa-clipboard action-purple"></i>

    <div class="action-content">
        <h3>نشر واجب</h3>
        <p>تكليف جديد للطلاب</p>
    </div>

    <i class="fa-solid fa-arrow-up-left-from-circle arrow"></i>

   </div>


            <!-- إعلان للطلاب -->
    <div class="action-card">

    <i class="fa-solid fa-bullhorn action-orange"></i>

    <div class="action-content">
        <h3>إعلان للطلاب</h3>
        <p>مشاركة تحديثات المقرر</p>
    </div>

    <i class="fa-solid fa-arrow-up-left-from-circle arrow"></i>

</div>

        </section>

    </main>

</div>

</body>
</html>