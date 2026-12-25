<!-- views/graduation/project-agreement.blade.php -->
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>اتفاقية مشروع التخرج</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        body {
            margin: 0;
            padding: 40px 20px;
            display: flex;
            justify-content: center;
            font-family: 'Cairo', sans-serif;
            background: #f5f7fb;
            color: #1f2a37;
        }
        .wrapper {
            width: min(1080px, 100%);
            display: flex;
            flex-direction: column;
            gap: 24px;
        }
        h1 {
            text-align: center;
            text-transform: uppercase;
            margin-bottom: 6px;
            color: #1c7ed6;
        }
        label {
            font-weight: bold;
            font-size: 15px;
            display: block;
            margin-top: 10px;
            margin-bottom: 6px;
        }
        input, select {
            width: 100%;
            font-size: 15px;
            padding: 8px;
            border-radius: 12px;
            border: 1.5px solid #e1e7ef;
            background: #fafcff;
        }
        .row {
            display: grid;
            grid-template-columns: repeat(auto-fit,minmax(240px,1fr));
            gap: 18px;
        }
        .students-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 15px;
            margin-top: 10px;
        }
        .students-table th {
            padding: 12px;
            text-align: center;
            font-weight: bold;
            background: rgba(28,126,214,0.08);
            border: 1px solid #e1e7ef;
        }
        .students-table td {
            padding: 10px;
            border: 1px solid #e1e7ef;
            background: #fff;
        }
        .agreement-box {
            border: 1px solid #000;
            padding: 12px;
            margin-top: 15px;
            font-size: 14px;
            border-radius: 6px;
            background: #ffffff;
            min-height: 120px;
        }
        .submit-btn {
            margin-top: 20px;
            padding: 12px 28px;
            background: #1c7ed6;
            color: white;
            font-size: 16px;
            font-weight: 600;
            border: none;
            border-radius: 12px;
            cursor: pointer;
        }
        .action-btn {
            display: inline-block;
            padding: 12px 28px;
            background: #eef4ff;
            color: #1864ab;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 600;
            text-decoration: none;
        }
        .success-msg {
            text-align: center;
            margin-bottom: 20px;
            padding: 12px;
            background: #d4edda;
            color: #155724;
            border-radius: 8px;
        }
    </style>
</head>

<body>

<div class="wrapper page-wrapper">

    <h1>اتفاقية مشروع التخرج</h1>
    <p class="muted" style="text-align:center;">
        تضمن هذه الاتفاقية توافق الطلاب مع المشرف قبل بدء رحلة مشروع التخرج.
    </p>
    @if(session('success'))
        <div class="success-msg">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('graduation.project.agreement.store') }}">
        @csrf

        <label>عنوان المشروع:</label>
        <input type="text" name="project_title" required>

        <div class="row">
            <div>
                <label>المشرف:</label>
                <input type="text" name="supervisor_name">
            </div>
            <div>
                <label>البريد الإلكتروني:</label>
                <input type="email" name="supervisor_email">
            </div>
        </div>

        <label style="margin-top:20px;">الطلاب:</label>

        <table class="students-table table">
            <tr>
                <th>رقم</th>
                <th>الاسم</th>
                <th>الكلية</th>
                <th>التخصص</th>
                <th>البريد الإلكتروني</th>
            </tr>

            @for($i = 0; $i < 3; $i++)
            <tr>
                <td>{{ $i+1 }}.</td>
                <td><input type="text" name="students[{{ $i }}][name]"></td>
                <td>
                    <select name="students[{{ $i }}][faculty]">
                        <option value="">اختر الكلية</option>
                        <option>كلية الاداب والعلوم</option>
                        <option>كلية العلوم التربوية</option>
                        <option>كلية المذاهب الفقهية</option>
                        <option>كلية الفنون والعمارة الاسلامية</option>
                        <option>كلية المال والاعمال</option>
                        <option>كلية الشيخ نوح القضاة للشريعة والقانون</option>
                        <option>كلية تكنولوجيا المعلومات</option>
                        <option>كلية الدعوة واصول الدين</option>
                    </select>
                </td>
                <td>
                    <input type="text" name="students[{{ $i }}][major]">
                </td>
                <td><input type="email" name="students[{{ $i }}][email]"></td>
            </tr>
            @endfor
        </table>

        <label>موعد الاجتماع الأسبوعي:</label>

        <div class="row" style="margin-top:12px;">
            <div>
                <label>الوقت:</label>
                <input type="text" name="meeting_time" placeholder="مثلاً 11:00 صباحاً">
            </div>
            <div>
                <label>اليوم:</label>
                <select name="meeting_day">
                    <option value="">اختر اليوم</option>
                    <option>السبت</option>
                    <option>الأحد</option>
                    <option>الاثنين</option>
                    <option>الثلاثاء</option>
                    <option>الأربعاء</option>
                    <option>الخميس</option>
                </select>
            </div>
        </div>

        <label>الاتفاقية:</label>
        <div class="agreement-box">
            <!-- نص الاتفاقية هنا -->
        </div>

        <button type="submit" class="submit-btn">إرسال</button>
    </form>

    <div style="text-align: center; margin-top: 30px;">
        <a href="{{ route('graduation') }}" class="action-btn">الرجوع</a>
    </div>

</div>

</body>
</html>
