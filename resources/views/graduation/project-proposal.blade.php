<!-- views/graduation/project-proposal.blade.php -->
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>نموذج مقترح مشروع التخرج</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        body {
            font-family: 'Cairo', sans-serif;
            background: #f5f7fb;
            color: #1f2a37;
            padding: 40px 20px;
            display: flex;
            justify-content: center;
        }

        .wrapper {
            width: min(960px, 100%);
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .wrapper header {
            text-align: center;
        }

        .wrapper h1 {
            letter-spacing: 2px;
            margin-bottom: 6px;
            color: #1c7ed6;
        }

        .wrapper p {
            color: #6c757d;
            margin: 0;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            border-radius: 12px;
            border: 1.5px solid #e1e7ef;
            background: #fafcff;
            font-size: 15px;
            margin-bottom: 12px;
            box-sizing: border-box;
        }

        button.btn {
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
            margin-bottom: 12px;
        }

        a.back-btn {
            display:inline-block;
            padding:12px 28px;
            background:#eef4ff;
            color:#1864ab;
            border-radius:12px;
            font-size:15px;
            font-weight:600;
            text-decoration:none;
            text-align:center;
        }
    </style>
</head>

<body>

<main class="page-wrapper wrapper">

    <header>
        <p class="tag">مقترح المشروع</p>
        <h1>PROJECT PROPOSAL</h1>
        <p>قدم نظرة عامة موجزة تساعد اللجنة على تقييم الفكرة.</p>
    </header>
    @if(session('success'))
        <div class="success-msg">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('graduation.project.proposal.store') }}">
        @csrf

        <div>
            <label>عنوان المشروع:</label>
            <input type="text" name="title" placeholder="أدخل عنوان قصير ووصفي" required>
        </div>

        <div>
            <label>وصف المشروع:</label>
            <textarea name="description"
                      placeholder="اذكر الفكرة العامة، المستخدمين المستهدفين، والنتيجة المتوقعة."
                      required></textarea>
        </div>

        <div>
            <label>أهداف المشروع:</label>
            <textarea name="objectives"
                      placeholder="اذكر الأهداف القابلة للقياس التي تسعى لتحقيقها."
                      required></textarea>
        </div>

        <div>
            <label>متطلبات المشروع:</label>
            <textarea name="requirements"
                      placeholder="اذكر الموارد الأساسية، الأدوات، والبيانات اللازمة."
                      required></textarea>
        </div>

        <button type="submit" class="btn">إرسال المقترح</button>
    </form>
 

    <div style="text-align: center; margin-top: 30px;">
        <a href="{{ route('graduation') }}" class="back-btn">الرجوع</a>
    </div>

</main>

</body>
</html>
