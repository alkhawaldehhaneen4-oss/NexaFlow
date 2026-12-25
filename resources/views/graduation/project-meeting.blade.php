<!-- views/graduation/project-meeting.blade.php -->
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>محضر اجتماع المشروع</title>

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
            width: min(100%, 960px);
            display: flex;
            flex-direction: column;
            gap: 22px;
        }

        h1 {
            text-align: center;
            text-transform: uppercase;
            margin-bottom: 4px;
            color: #1c7ed6;
        }

        .panel {
            border: 1.5px solid rgba(28,126,214,0.2);
            padding: 20px 22px;
            background: #ffffff;
            border-radius: 16px;
        }

        .label {
            font-weight: bold;
            font-size: 15px;
            display: block;
            margin-bottom: 6px;
        }

        select,
        input[type="date"],
        input[type="text"],
        input[type="number"] {
            font-family: inherit;
            font-size: 15px;
        }

        .row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 18px;
            margin-bottom: 12px;
        }

        .field {
            display: flex;
            flex-direction: column;
        }

        .title-input {
            min-height: 55px;
        }

        .inline-text {
            font-weight: bold;
            margin-right: 6px;
        }

        ol {
            margin: 0;
            padding-left: 22px;
        }

        ol li {
            margin-bottom: 10px;
        }

        .number-input {
            width: 100%;
            min-height: 34px;
        }

        .sign-input {
            width: 100%;
        }

        .btn.submit-btn {
            margin-top: 10px;
            float: none;
            align-self: flex-end;
            padding: 12px 28px;
            background: #1c7ed6;
            color: white;
            font-size: 16px;
            font-weight: 600;
            border: none;
            border-radius: 12px;
            cursor: pointer;
        }

        .success-msg {
            text-align: center;
            padding: 12px;
            background: #d4edda;
            color: #155724;
            border-radius: 8px;
        }
    </style>
</head>
<body>

<div class="wrapper page-wrapper">

    <div style="text-align:center;">
        <p class="tag">متابعة الاجتماعات</p>
        <h1>محضر اجتماع المشروع</h1>
        <p class="muted">
            قم بتوثيق أهم النقاط في كل اجتماع لضمان متابعة دقيقة للمشروع.
        </p>
    </div>
    @if(session('success'))
        <div class="success-msg">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('graduation.project.meeting.store') }}">
        @csrf

        <div class="panel">
            <span class="label">عنوان المشروع:</span>
            <input type="text" name="project_title" class="title-input" placeholder="اكتب اسم المشروع">
        </div>

        <div class="panel">

            <div class="row">
                <div class="field">
                    <span class="label">رقم الاجتماع:</span>
                    <select name="meeting_number" required>
                        <option value="">اختر…</option>
                        @for($i = 1; $i <= 20; $i++)
                            <option value="{{ $i }}">{{ $i }}</option>
                        @endfor
                    </select>
                </div>

                <div class="field">
                    <span class="label">تاريخ الاجتماع:</span>
                    <input type="date" name="meeting_date" required>
                </div>
            </div>

            <span class="label" style="margin-top: 10px;">
                المهام المنجزة:
            </span>
            <ol>
                @for($i=0; $i<4; $i++)
                    <li>
                        <input type="text" name="completed_{{ $i+1 }}" class="number-input">
                    </li>
                @endfor
            </ol>

            <span class="label" style="margin-top: 18px;">
                المهام المتوقعة حتى الاجتماع القادم:
            </span>
            <ol>
                @for($i=0; $i<4; $i++)
                    <li>
                        <input type="text" name="next_{{ $i+1 }}" class="number-input">
                    </li>
                @endfor
            </ol>

            <div style="margin-top: 20px;" class="row">
                <div class="field">
                    <span class="inline-text">
                        نسبة المهام المنجزة:
                    </span>
                    <input type="number"
                           name="tasks_percent"
                           min="0"
                           max="100"
                           style="max-width:140px;"> %
                </div>

                <div class="field">
                    <span class="inline-text">المشرف:</span>
                    <input type="text" name="supervisor" class="sign-input">
                </div>
            </div>

        </div>

        <div class="panel">
            <span class="inline-text">رئيس القسم:</span>
            <input type="text" name="head_of_department" class="sign-input">
        </div>

        <button class="btn submit-btn" type="submit">
            إرسال
        </button>

    </form>

    <div style="text-align: center; margin-top: 30px;">
        <a href="{{ route('graduation') }}"
           style="display:inline-block;padding:12px 28px;background:#eef4ff;color:#1864ab;
                  border-radius:12px;font-size:15px;font-weight:600;text-decoration:none;">
            الرجوع
        </a>
    </div>

</div>

</body>
</html>
