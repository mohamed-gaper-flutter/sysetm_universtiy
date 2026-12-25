<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>College Hub - جميع الصفحات</title>
  <link rel="stylesheet" href="{{ asset('assets/libarary/fontawesome-free-6.7.2-web/css/all.min.css') }}" />
  {{-- <link rel="stylesheet" href="fontawesome-free-7.3.1-web/css/all.min.css"> --}}
  <link rel="stylesheet" href="{{ asset('css/Admin/style.css') }}">
</head>
<body>

  <!-- القائمة الجانبية -->
  <aside class="sidebar">
    <div>
      <div class="logo-area">
        <div class="logo-icon"><i class="fa-solid fa-graduation-cap"></i></div>
        <div class="logo-text">College <span>Hub</span></div>
      </div>

      <div class="nav-section-title">مساحة العمل</div>

      <ul class="nav-list">
        <li><a href="#overview"><i class="fa-solid fa-border-all"></i> نظرة عامة</a></li>
        <li><a href="#schedules"><i class="fa-regular fa-calendar"></i> الجداول الدراسية</a></li>
        <li><a href="#departments"><i class="fa-solid fa-graduation-cap"></i> الأقسام</a></li>
        <li><a href="#announcements"><i class="fa-solid fa-bullhorn"></i> الإعلانات العامة</a></li>
        <li><a href="#users"><i class="fa-solid fa-users"></i> إدارة المستخدمين</a></li>
        <li><a href="#requests"><i class="fa-regular fa-square-check"></i> مراجعة الطلبات</a></li>
      </ul>
    </div>

    <div class="sidebar-bottom">
      <div class="preview-box">
        <div class="preview-box-header">
          <span class="preview-icon"><i class="fa-solid fa-sliders"></i></span>
          <span>مساحة معاينة</span>
        </div>
        <p>التغييرات والإجراءات هنا مؤقتة لهذه الجلسة فقط.</p>
      </div>

      <div class="user-profile">
        <div class="user-info">
          <div class="user-avatar">s</div>
          <div class="user-details">
            <h4>اسم المستخدم</h4>
            <span>إدارة / شؤون</span>
          </div>
        </div>
        <i class="fa-solid fa-arrow-right-from-bracket logout-icon"></i>
      </div>
    </div>
  </aside>

  <!-- المحتوى الرئيسي -->
  <div class="main-wrapper">

    <header class="topbar">
      <div class="topbar-right">
        <div class="breadcrumb">
          <span>بوابة College Hub</span>
          <strong>لوحة التحكم</strong>
        </div>

        <div class="search-box">
          <i class="fa-solid fa-magnifying-glass"></i>
          <input type="text" placeholder="ابحث في مساحة العمل...">
        </div>
      </div>

      <div class="topbar-left">
        <span class="demo-badge">عرض تجريبي</span>
        <button class="icon-btn"><i class="fa-regular fa-bell"></i></button>
        <span class="role-label">تجربة دور</span>
        <select class="role-select">
          <option>إدارة / شؤون</option>
        </select>
      </div>
    </header>

    <main class="content">

      <!-- الصفحة الأولى: نظرة عامة -->
      <section id="overview" class="page-block">

        <div class="welcome-banner">
          <div class="welcome-text">
            <div class="date">الأربعاء، ١٨ نوفمبر ٢٠٢٦</div>
            <h1>مرحباً اسم المستخدم</h1>
            <div class="subtitle">شؤون الكلية &nbsp;•&nbsp; إدارة / شؤون</div>
          </div>

          <div class="semester-info">
            <span class="semester-badge">الفصل الدراسي الأول</span>
            <span class="academic-year">العام الأكاديمي ٢٠٢٦ — ٢٠٢٧</span>
          </div>
        </div>

        <ul class="stats-grid">
          <li class="stat-card">
            <div class="stat-icon icon-blue"><i class="fa-solid fa-users"></i></div>
            <div class="stat-title">مستخدمون نشطون</div>
            <div class="stat-value">287</div>
            <div class="stat-desc">من جميع الأدوار</div>
          </li>

          <li class="stat-card">
            <div class="stat-icon icon-green"><i class="fa-solid fa-graduation-cap"></i></div>
            <div class="stat-title">الأقسام</div>
            <div class="stat-value">4</div>
            <div class="stat-desc">أقسام أكاديمية</div>
          </li>

          <li class="stat-card">
            <div class="stat-icon icon-purple"><i class="fa-solid fa-book-open"></i></div>
            <div class="stat-title">مقررات هذا الفصل</div>
            <div class="stat-value">38</div>
            <div class="stat-desc">موزعة على الأقسام</div>
          </li>

          <li class="stat-card">
            <div class="stat-icon icon-yellow"><i class="fa-solid fa-shield-halved"></i></div>
            <div class="stat-title">طلبات للمراجعة</div>
            <div class="stat-value">3</div>
            <div class="stat-desc">تحتاج إجراءً</div>
          </li>
        </ul>

        <div class="two-col-grid">

          <div class="card">
            <div class="card-header">
              <div>
                <h2><i class="fa-regular fa-clipboard"></i> طلبات تحتاج إلى مراجعة</h2>
                <p>مواد وتعديلات مقدمة من الهيئة</p>
              </div>
            </div>

            <ul class="item-list">
              <li>
                <div class="item-info">
                  <h4>إضافة ملخص هياكل البيانات</h4>
                  <span>أحمد السالم · مدرس</span>
                </div>
                <span class="status-pill status-pending">قيد المراجعة</span>
              </li>

              <li>
                <div class="item-info">
                  <h4>تحديث موعد الاختبار النصفي</h4>
                  <span>نورة الحربي · مدرسة</span>
                </div>
                <span class="status-pill status-pending">قيد المراجعة</span>
              </li>
            </ul>
          </div>

          <div class="card">
            <div class="card-header">
              <div>
                <h2><i class="fa-regular fa-clock"></i> آخر النشاطات</h2>
                <p>مؤشرات النظام</p>
              </div>
            </div>

            <ol class="activity-list">
              <li>
                <span class="check-circle"><i class="fa-solid fa-check"></i></span>
                <div class="item-info">
                  <h4>تمت إضافة مواد جديدة للمقررات</h4>
                  <span>قبل 20 دقيقة</span>
                </div>
              </li>

              <li>
                <span class="check-circle"><i class="fa-solid fa-check"></i></span>
                <div class="item-info">
                  <h4>تم تحديث جدول قسم البرمجة</h4>
                  <span>قبل ساعة</span>
                </div>
              </li>

              <li>
                <span class="check-circle"><i class="fa-solid fa-check"></i></span>
                <div class="item-info">
                  <h4>تمت مراجعة طلبين</h4>
                  <span>اليوم</span>
                </div>
              </li>
            </ol>
          </div>
        </div>

        <div class="card">
          <div class="card-header">
            <h2><i class="fa-solid fa-graduation-cap"></i> نظرة سريعة على الأقسام</h2>
            <span class="card-count">4 أقسام</span>
          </div>

          <ul class="item-list">
            <li>
              <div class="dept-name"><span class="dot dot-blue"></span> برمجة</div>
              <span class="dept-meta">186 طالب &nbsp;&nbsp; 42 مقرر</span>
            </li>
            <li>
              <div class="dept-name"><span class="dot dot-green"></span> شبكات</div>
              <span class="dept-meta">94 طالب &nbsp;&nbsp; 26 مقرر</span>
            </li>
            <li>
              <div class="dept-name"><span class="dot dot-purple"></span> ميكاترونكس</div>
              <span class="dept-meta">128 طالب &nbsp;&nbsp; 31 مقرر</span>
            </li>
            <li>
              <div class="dept-name"><span class="dot dot-yellow"></span> طاقة</div>
              <span class="dept-meta">72 طالب &nbsp;&nbsp; 18 مقرر</span>
            </li>
          </ul>
        </div>

        <ul class="quick-actions">
          <li>
            <a href="#schedules" class="action-card">
              <div class="action-icon icon-blue"><i class="fa-regular fa-calendar"></i></div>
              <div class="item-info">
                <h4>تعديل الجدول</h4>
                <span>إضافة أو حذف موعد</span>
              </div>
            </a>
          </li>

          <li>
            <a href="#departments" class="action-card">
              <div class="action-icon icon-green"><i class="fa-solid fa-graduation-cap"></i></div>
              <div class="item-info">
                <h4>إدارة الأقسام</h4>
                <span>تنظيم البرامج الأكاديمية</span>
              </div>
            </a>
          </li>

          <li>
            <a href="#announcements" class="action-card">
              <div class="action-icon icon-yellow"><i class="fa-solid fa-bullhorn"></i></div>
              <div class="item-info">
                <h4>إعلان عام</h4>
                <span>إشعار مجتمع الكلية</span>
              </div>
            </a>
          </li>
        </ul>

      </section>
            <!-- الصفحة الثانية: الجداول الدراسية -->
      <section id="schedules" class="page-block">
        <div class="card">
          <div class="card-header">
            <div>
              <h2><i class="fa-regular fa-calendar-days"></i> إدارة الجداول الدراسية</h2>
              <p>أضف موعداً جديداً إلى الجدول العام</p>
            </div>
          </div>

          <div class="alert-bar">
            <i class="fa-solid fa-circle-info alert-icon"></i>
            <span>تعديلات الجدول محفوظة في حالة الواجهة الحالية فقط.</span>
          </div>

          <form>
            <div class="form-grid">
              <div class="form-group">
                <label>اسم المقرر</label>
                <input type="text" class="form-control" placeholder="مثال: مقدمة في البرمجة">
              </div>

              <div class="form-group">
                <label>اليوم</label>
                <select class="form-control">
                  <option>الأحد</option>
                  <option>الإثنين</option>
                  <option>الثلاثاء</option>
                </select>
              </div>

              <div class="form-group">
                <label>الوقت</label>
                <input type="text" class="form-control" value="08:00 ص">
              </div>

              <div class="form-group">
                <label>القاعة</label>
                <input type="text" class="form-control" value="ق 204">
              </div>
            </div>

            <button type="button" class="btn-primary">
              <i class="fa-solid fa-plus"></i> إضافة إلى الجدول
            </button>
          </form>
        </div>

        <div class="card">
          <div class="card-header">
            <div>
              <h2><i class="fa-regular fa-calendar"></i> مواعيد الجدول</h2>
              <p>الفصل الدراسي الحالي</p>
            </div>
          </div>

          <ol class="item-list">
            <li>
              <div class="row-flex">
                <div class="stat-icon icon-purple icon-inline">
                  <i class="fa-regular fa-calendar"></i>
                </div>
                <div class="item-info">
                  <h4>هياكل البيانات</h4>
                  <span>الأحد · 08:00 ص · ق 204</span>
                </div>
              </div>

              <div class="btn-block-group">
                <button class="btn-edit">تعديل</button>
                <button class="btn-delete">حذف</button>
              </div>
            </li>

            <li>
              <div class="row-flex">
                <div class="stat-icon icon-purple icon-inline">
                  <i class="fa-regular fa-calendar"></i>
                </div>
                <div class="item-info">
                  <h4>قواعد البيانات</h4>
                  <span>الثلاثاء · 10:00 ص · م 112</span>
                </div>
              </div>

              <div class="btn-block-group">
                <button class="btn-edit">تعديل</button>
                <button class="btn-delete">حذف</button>
              </div>
            </li>
          </ol>
        </div>
      </section>

      <!-- الصفحة الثالثة: الأقسام -->
      <section id="departments" class="page-block">
        <div class="card">
          <div class="card-header">
            <div>
              <h2><i class="fa-solid fa-building-columns"></i> إدارة الأقسام</h2>
              <p>نظرة عامة على أقسام الكلية</p>
            </div>
          </div>

          <label class="field-hint">اسم القسم الجديد</label>

          <div class="inline-form">
            <input type="text" class="form-control" placeholder="أدخل اسم القسم">
            <button class="btn-primary">
              <i class="fa-solid fa-plus"></i> إضافة قسم
            </button>
          </div>

          <ul class="item-list">
            <li>
              <div class="row-flex">
                <div class="stat-icon icon-blue icon-inline">
                  <i class="fa-solid fa-graduation-cap"></i>
                </div>
                <div class="item-info">
                  <h4>برمجة - Software Engineering</h4>
                  <span>42 مقرر · 186 طالباً</span>
                </div>
              </div>
              <span class="status-pill status-active">نشط</span>
            </li>

            <li>
              <div class="row-flex">
                <div class="stat-icon icon-blue icon-inline">
                  <i class="fa-solid fa-graduation-cap"></i>
                </div>
                <div class="item-info">
                  <h4>شبكات - Networking</h4>
                  <span>26 مقرراً · 94 طالباً</span>
                </div>
              </div>
              <span class="status-pill status-active">نشط</span>
            </li>

            <li>
              <div class="row-flex">
                <div class="stat-icon icon-blue icon-inline">
                  <i class="fa-solid fa-graduation-cap"></i>
                </div>
                <div class="item-info">
                  <h4>ميكاترونكس - Mechatronics</h4>
                  <span>26 مقرراً · 94 طالباً</span>
                </div>
              </div>
              <span class="status-pill status-active">نشط</span>
            </li>

            <li>
              <div class="row-flex">
                <div class="stat-icon icon-blue icon-inline">
                  <i class="fa-solid fa-graduation-cap"></i>
                </div>
                <div class="item-info">
                  <h4>طاقة - Energy</h4>
                  <span>26 مقرراً · 94 طالباً</span>
                </div>
              </div>
              <span class="status-pill status-active">نشط</span>
            </li>
          </ul>
        </div>
      </section>

      <!-- الصفحة الرابعة: الإعلانات العامة -->
      <section id="announcements" class="page-block">
        <div class="card">
          <div class="card-header">
            <div>
              <h2><i class="fa-solid fa-bullhorn"></i> الإعلانات العامة</h2>
              <p>أرسل تحديثاً إلى مجتمع الكلية</p>
            </div>
          </div>

          <div class="form-group form-group-spaced">
            <label>نص الإعلان</label>
            <textarea class="form-control" placeholder="اكتب إعلاناً عاماً..."></textarea>
          </div>

          <button class="btn-primary">
            <i class="fa-solid fa-bullhorn"></i> نشر الإعلان
          </button>
        </div>
                <div class="card">
          <div class="card-header">
            <h2><i class="fa-regular fa-bell"></i> الإعلانات المنشورة</h2>
          </div>

          <ol class="item-list">
            <li>
              <div class="row-flex">
                <div class="stat-icon icon-blue icon-inline">
                  <i class="fa-regular fa-bell"></i>
                </div>
                <div class="item-info">
                  <h4>بداية التسجيل للفصل الدراسي الثاني يوم الأحد القادم.</h4>
                  <span>نُشر في مساحة المعاينة</span>
                </div>
              </div>
            </li>
          </ol>
        </div>
      </section>

      <!-- الصفحة الخامسة: إدارة المستخدمين -->
      <section id="users" class="page-block">
        <div class="card">
          <div class="card-header">
            <div>
              <h2><i class="fa-solid fa-users"></i> إدارة المستخدمين</h2>
              <p>4 مستخدمين في النظام</p>
            </div>
          </div>

          <div class="alert-bar">
            <i class="fa-solid fa-circle-info alert-icon"></i>
            <span>تغييرات الحالة مؤقتة ولا تمنح صلاحيات فعلية خارج هذه المعاينة.</span>
          </div>

          <div class="users-header">
            <span>المستخدم</span>
            <span>الدور</span>
            <span>القسم</span>
            <span>الحالة</span>
            <span>الإجراء</span>
          </div>

          <ul>
            <li class="user-row">
              <div class="user-cell">
                <div class="letter-avatar">م</div>
                <div class="item-info">
                  <h4>محمد علي</h4>
                  <span>mohamed.ali@college.edu</span>
                </div>
              </div>
              <span class="cell-text">طالب</span>
              <span class="cell-text">برمجة</span>
              <span class="status-dot active">نشط</span>
              <div><button class="btn-outline">إيقاف مؤقت</button></div>
            </li>

            <li class="user-row">
              <div class="user-cell">
                <div class="letter-avatar">د</div>
                <div class="item-info">
                  <h4>د. نورة الحربي</h4>
                  <span>noura.harbi@college.edu</span>
                </div>
              </div>
              <span class="cell-text">مدرسة</span>
              <span class="cell-text">شبكات</span>
              <span class="status-dot active">نشط</span>
              <div><button class="btn-outline">إيقاف مؤقت</button></div>
            </li>

            <li class="user-row">
              <div class="user-cell">
                <div class="letter-avatar">س</div>
                <div class="item-info">
                  <h4>سارة العتيبي</h4>
                  <span>sara.otaibi@college.edu</span>
                </div>
              </div>
              <span class="cell-text">معيدة</span>
              <span class="cell-text">ميكاترونكس</span>
              <span class="status-dot active">نشط</span>
              <div><button class="btn-outline">إيقاف مؤقت</button></div>
            </li>

            <li class="user-row user-row-last">
              <div class="user-cell">
                <div class="letter-avatar">خ</div>
                <div class="item-info">
                  <h4>خالد السالم</h4>
                  <span>khaled.salem@college.edu</span>
                </div>
              </div>
              <span class="cell-text">طالب</span>
              <span class="cell-text">طاقة</span>
              <span class="status-dot suspended">موقوف</span>
              <div><button class="btn-outline btn-activate">تفعيل</button></div>
            </li>
          </ul>
        </div>
      </section>

      <!-- الصفحة السادسة: مراجعة الطلبات -->
      <section id="requests" class="page-block">
        <div class="card">
          <div class="card-header">
            <div>
              <h2><i class="fa-regular fa-square-check"></i> مراجعة الطلبات</h2>
              <p>اعتماد المواد والتعديلات المقترحة</p>
            </div>
          </div>

          <ol class="item-list">
            <li>
              <div class="row-flex">
                <div class="stat-icon icon-blue icon-inline">
                  <i class="fa-solid fa-book-open"></i>
                </div>
                <div class="item-info">
                  <h4>إضافة ملخص هياكل البيانات</h4>
                  <span>أحمد السالم · مدرس · مادة تعليمية</span>
                </div>
              </div>

              <div class="approval-actions">
                <span class="status-pill status-pending">قيد المراجعة</span>
                <button class="btn-approve" title="قبول">
                  <i class="fa-solid fa-check"></i>
                </button>
                <button class="btn-reject" title="رفض">
                  <i class="fa-solid fa-xmark"></i>
                </button>
              </div>
            </li>

            <li>
              <div class="row-flex">
                <div class="stat-icon icon-blue icon-inline">
                  <i class="fa-solid fa-book-open"></i>
                </div>
                <div class="item-info">
                  <h4>تحديث موعد الاختبار النصفي</h4>
                  <span>نورة الحربي · مدرسة · تعديل جدول</span>
                </div>
              </div>

              <div class="approval-actions">
                <span class="status-pill status-pending">قيد المراجعة</span>
                <button class="btn-approve" title="قبول">
                  <i class="fa-solid fa-check"></i>
                </button>
                <button class="btn-reject" title="رفض">
                  <i class="fa-solid fa-xmark"></i>
                </button>
              </div>
            </li>

            <li>
              <div class="row-flex">
                <div class="stat-icon icon-blue icon-inline">
                  <i class="fa-solid fa-book-open"></i>
                </div>
                <div class="item-info">
                  <h4>إعلان الساعات المكتبية</h4>
                  <span>سارة العتيبي · معيدة · إعلان</span>
                </div>
              </div>

              <div class="approval-actions">
                <span class="status-pill status-pending">قيد المراجعة</span>
                <button class="btn-approve" title="قبول">
                  <i class="fa-solid fa-check"></i>
                </button>
                <button class="btn-reject" title="رفض">
                  <i class="fa-solid fa-xmark"></i>
                </button>
              </div>
            </li>
          </ol>
        </div>
      </section>

    </main>
  </div>

</body>
</html>