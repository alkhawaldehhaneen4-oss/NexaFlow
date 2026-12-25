<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DoctorController extends Controller
{
    public function dashboard()
    {
       
        $freeCourses = DB::table('free_course_requests')
            ->where('status', 'pending')
            ->get()
            ->map(function($item){
                return [
                    'id' => $item->request_id,
                    'title' => $item->course_name,
                    'student' => $item->student_name,
                    'type' => 'طلب مادة حرة',
                    'date' => $item->request_date,
                    'isNew' => true,
                    'summary' => '',
                    'fields' => [
                        'الكلية' => $item->college,
                        'التخصص' => $item->major,
                        'وزن المادة' => $item->course_weight,
                        'رقم المادة' => $item->course_number,
                        'المرشد الأكاديمي' => $item->academic_advisor,
                        'رئيس القسم' => $item->department_head,
                    ],
                ];
            });
        $absences = DB::table('absence_excuses')
            ->where('status', 'pending')
            ->get()
            ->map(function($item){
                return [
                    'id' => $item->excuse_id,
                    'title' => 'عذر غياب',
                    'student' => $item->student_id,
                    'type' => 'طلب عذر غياب',
                    'date' => $item->absence_date,
                    'isNew' => true,
                    'summary' => $item->reason,
                    'fields' => [
                        'اليوم' => $item->day_of_week,
                        'المرفق' => $item->attachment_path,
                    ],
                ];
            });
        $gradeReviews = DB::table('grade_review_requests')
            ->where('status', 'pending')
            ->get()
            ->map(function($item){
                return [
                    'id' => $item->review_id,
                    'title' => $item->course_name,
                    'student' => $item->student_name,
                    'type' => 'مراجعة علامة',
                    'date' => $item->submitted_at,
                    'isNew' => true,
                    'summary' => $item->modification_reason,
                    'fields' => [
                        'الفصل الدراسي' => $item->semester,
                        'العام الدراسي' => $item->academic_year,
                        'العلامة قبل التعديل' => $item->before_total_numeric,
                        'العلامة بعد التعديل' => $item->after_total_numeric,
                        'اسم المدرس' => $item->teacher_name,
                    ],
                ];
            });
        $submissions = $freeCourses->merge($absences)->merge($gradeReviews);

        return view('doctor', compact('submissions'));
    }
    public function updateSubmissionStatus(Request $request, $type, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,rejected',
        ]);

        switch ($type) {
            case 'free-course':
                DB::table('free_course_requests')->where('request_id', $id)->update(['status' => $request->status]);
                break;

            case 'absence':
                DB::table('absence_excuses')->where('excuse_id', $id)->update(['status' => $request->status]);
                break;

            case 'grade-review':
                DB::table('grade_review_requests')->where('review_id', $id)->update(['status' => $request->status]);
                break;

            default:
                return back()->withErrors(['error' => 'نوع الطلب غير معروف']);
        }

        return back()->with('success', 'تم تحديث الحالة بنجاح');
    }
}
