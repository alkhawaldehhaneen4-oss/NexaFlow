<form method="POST" action="/weekly-report/store">
    @csrf

    <input type="text" name="student_name" placeholder="اسم الطالب">
    <input type="text" name="student_number" placeholder="رقم الطالب">
    <input type="text" name="training_organization" placeholder="مؤسسة التدريب">
    <input type="number" name="report_number" placeholder="رقم التقرير">
    <input type="date" name="report_date">

    <input type="text" name="supervisor" placeholder="المشرف">
    <input type="text" name="head_of_department" placeholder="رئيس القسم">

    <h4>المهام</h4>
    @for ($i = 0; $i < 7; $i++)
        <input type="text" name="tasks[]" placeholder="مهمة {{ $i+1 }}">
    @endfor

    <button type="submit">حفظ</button>
</form>
