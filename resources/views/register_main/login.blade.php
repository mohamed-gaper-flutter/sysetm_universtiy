
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HTI - تسجيل الدخول</title>
    <link rel="stylesheet" href="{{ asset('css/register_main/style.css') }}">
</head>

<body>

    <main class="auth-container">

        <section class="form-section">

            <div class="brand">
                <span class="brand-name">HTI</span>
                <div class="brand-icon">HTI</div>
            </div>

            <h1 class="form-heading">مرحباً بعودتك</h1>
            <p class="form-description">سجل الدخول إلى حسابك الأكاديمي.</p>

            <div class="switch-box">
                <a href="{{ route('RegisterController.register') }}">إنشاء حساب جديد</a>
                <a href="{{ route('RegisterController.login') }}" class="active">تسجيل الدخول</a>
            </div>

            <form action="{{ route('StudentController.index') }}">
           @csrf
                <div class="form-group">
                    <label for="role">الدور الوظيفي</label>
                    <select id="role">
                        <option>طالب</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="student-id">البريد الجامعي / الرقم الجامعي / الوظيفي</label>
                    <input type="text" id="student-id">
                </div>

                <div class="form-group">
                    <label for="password">كلمة المرور</label>
                    <input type="password" id="password">
                </div>

                <label class="remember">
                    <input type="checkbox">
                    تذكرني على هذا الجهاز
                </label>

                <button type="submit" class="submit-btn">
                    تسجيل الدخول ←
                </button>

                <p class="help-text">
                    للمساعدة في استعادة الوصول، يرجى التواصل مع شؤون الطلاب.
                </p>

            </form>

        </section>

        <aside class="promo-card">

            <div class="promo-brand">
                <span class="brand-name">HTI</span>
                <div class="brand-icon">HTI</div>
            </div>

            <div class="shape"></div>

            <div class="promo-content">
                <p class="promo-small">حرم جامعي أكثر اتصالاً</p>

                <h2 class="promo-title">
                 ابدأ رحلتك
                <span>الأكاديمية بثقة.</span>
                </h2>

                <p class="promo-description">
                    منظومة جامعية تجمع التعلم، والتواصل، والخدمات الأكاديمية في مساحة واحدة ومتكاملة.
                </p>
            </div>

            <p class="promo-footer">
                  المعهد التكنولوجي العالي ببني سويف - 2026
            </p>

        </aside>

    </main>

</body>
</html>


