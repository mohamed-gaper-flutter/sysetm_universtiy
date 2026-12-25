
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HTI - إنشاء حساب جامعي</title>
    <link rel="stylesheet" href="{{ asset('css/register_main/style.css') }}">
</head>

<body>

    <main class="auth-container">

        <section class="form-section">

            <div class="brand">
                <span class="brand-name">HTI</span>
                <div class="brand-icon">HTI</div>
            </div>

            <h1 class="form-heading">إنشاء حساب جامعي</h1>
            <p class="form-description">
                أدخل بياناتك الرسمية لإتمام التسجيل والتحقق من هويتك.
            </p>

            <div class="switch-box">
                <a href="{{ route('RegisterController.register') }}" class="active">إنشاء حساب جديد</a>
                <a href="{{ route('RegisterController.login') }}">تسجيل الدخول</a>
            </div>

            <form action="{{ route('StudentController.index') }}">
                  @csrf
                <div class="form-group">
                    <label for="account-type">نوع الحساب</label>
                    <select id="account-type">
                        <option>طالب</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="fullname">الاسم بالكامل</label>
                    <input type="text" id="fullname">
                </div>

                <div class="form-grid">

                    <div class="form-group">
                        <label for="email">البريد الإلكتروني</label>
                        <input type="email" id="email">
                    </div>

                    <div class="form-group">
                        <label for="phone">رقم الهاتف (11 رقماً)</label>
                        <input type="tel" id="phone">
                    </div>

                    <div class="form-group">
                        <label for="university-id">الرقم الجامعي</label>
                        <input type="text" id="university-id">
                    </div>

                    <div class="form-group">
                        <label for="department">الفرقة الدراسية</label>
                        <select id="department">
                            <option>اختر الفرقة</option>
                            <option>الفرقة الأولى</option>
                            <option>الفرقة الثانية</option>
                            <option>الفرقة الثالثة</option>
                            <option>الفرقة الرابعة</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="major">القسم الرئيسي</label>
                        <select id="major">
                            <option>اختر القسم</option>
                            <option>برمجة</option>
                            <option>شبكات</option>
                            <option>ميكاترونكس</option>
                            <option>طاقة متجددة</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="year">السنة الدراسية</label>
                        <select id="year">
                            <option>اختر السنة</option>
                            <option>2026</option>
                            <option>2027</option>
                            <option>2028</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="password">كلمة المرور</label>
                        <input type="password" id="password">
                    </div>

                    <div class="form-group">
                        <label for="confirm-password">تأكيد كلمة المرور</label>
                        <input type="password" id="confirm-password">
                    </div>

                </div>

                <p class="form-description">
                    يجب أن تتكون كلمة المرور من 12 خانة على الأقل، وتتضمن أحرفاً صغيرة وكبيرة وأرقاماً ورموزاً.
                </p>

                <button type="submit" class="submit-btn">
                    إنشاء الحساب والتحقق
                </button>

            </form>

        </section>

        <aside class="promo-card">

            <div class="promo-brand">
                <span class="brand-name">HTI</span>
                <div class="brand-icon">HTI</div>
            </div>

            <div class="shape"></div>

            <div class="promo-content">
                <p class="promo-small">ملف جامعي موحد</p>

                <h2 class="promo-title">
                  كل تفاصيل رحلتك
                <span>الأكاديمية في مكان واحد.</span>
             
                </h2>

                <p class="promo-description">
                    أنشئ حسابك بمعلوماتك الرسمية للوصول إلى الخدمات الأكاديمية والتواصل الجامعي.
                </p>
            </div>

            <p class="promo-footer">
                 المعهد التكنولوجي العالي ببني سويف - 2026
            </p>

        </aside>

    </main>

</body>
</html>


