<!DOCTYPE html>
<html lang="ar">

<head>
    <meta charset="UTF-8">
    <title>المجتمع والدردشة | College Hub</title>

    <link rel="stylesheet" href="{{asset('css/Student/style.css')}}">
</head>

<body>

    <!-- Header -->
    <header class="topbar">

        <h2>المجتمع والدردشة</h2>

        <div class="top-actions">

            <span class="online"></span>

            <span class="role">
                Student / طالب
            </span>

            <a href="{{ route('StudentController.index') }}" class="logout">↪</a>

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

        <!-- Welcome -->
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

        <!-- Community -->
        <section class="chat-shell">

            <!-- Community Header -->
            <div class="chat-header">

                <div>

                    <h2>المجتمع</h2>

                    <p>
                        برمجة - Software Engineering
                    </p>

                </div>

                <div class="iconbox">
                    ☏
                </div>

            </div>

            <!-- Channels -->
            <div class="channel-list">

                <div style="color:#8998b0;font-weight:700;margin:0 8px 8px">
                    القسم
                </div>

                <div class="channel active">

                    <span>
                        # عام : دفعة القسم
                    </span>

                    <small>12</small>

                </div>

                <div class="channel">

                    <span>
                        ▤ موجز الموارد
                    </span>

                    <small>3</small>

                </div>

                <div class="notice"
                     style="background:#142137;border-color:#293750;color:#9eacc2">

                    تابع المحادثة العامة وادخل شعبة حسابك المسجلة.

                </div>

                <div style="display:flex;justify-content:space-between;color:#8f9bb0;margin:18px 10px 0">

                    <b>مركز الشعب</b>

                    <small>Section Hub</small>

                </div>

            </div>

            <!-- Chat Header -->
            <div class="chat-header">

                <div>

                    <small style="color:#91a0b7">
                        Department-wide · Batch Chat
                    </small>

                    <h2 style="margin-top:7px">
                        محادثة القسم العامة
                    </h2>

                    <p>
                        برمجة - Software Engineering
                    </p>

                </div>

                <div class="iconbox">
                    ☏
                </div>

            </div>

            <!-- Chat Information -->
            <div class="chat-info">

                ♧ محادثة مشتركة بين جميع شعب القسم

                <span style="float:left">
                    4 رسائل
                </span>

            </div>

            <!-- Message 1 -->
            <div class="message">

                <span class="who">

                    د. ريم القحطاني

                    <small style="display:inline;color:#c5a477">
                        دكتور
                    </small>

                </span>

                <small>
                    برمجة - Software Engineering · القسم العام
                </small>

                <small>
                    10:21 ص
                </small>

                <p>
                    نعم، يشمل المحاضرتين الثالثة والرابعة.
                    أضفت ملخص المراجعة إلى الموارد.
                </p>

            </div>

            <!-- Message 2 -->
            <div class="message">

                <span class="who">
                    أحمد محمد
                </span>

                <small>
                    10:35 ص
                </small>

                <p>
                    شكراً دكتورة، تم الاطلاع على الملخص.
                </p>

            </div>

            <!-- Write Message -->
            <div class="chat-compose">

                <input
                    type="text"
                    placeholder="اكتب رسالة إلى القسم..."
                >

                <button
                    style="border:0;border-radius:12px;background:#263650;color:white;padding:0 18px;font-size:22px">

                    ➤

                </button>

            </div>

            <div style="padding:0 18px 18px;color:#8290a6;font-size:12px">

                PDF و DOCX وصور حتى 15 MB · المعاينة محلية فقط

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

        <a href=" {{ route('StudentController.community') }}" class="active">

            <span class="nav-icon">☏</span>

            المجتمع والدردشة

        </a>

        <a href="{{ route('StudentController.index') }}">

            <span class="nav-icon">▦</span>

            الرئيسية

        </a>

    </nav>

</body>
</html>