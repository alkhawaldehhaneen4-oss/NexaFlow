<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    public function graduation()
    {
        return view('graduation');
    }

    public function projectData()
    {
        return view('graduation.project-data');
    }

    public function projectAgreement()
    {
        return view('graduation.project-agreement');
    }

    public function projectMeeting()
    {
        return view('graduation.project-meeting');
    }

    public function projectProposal()
    {
        return view('graduation.project-proposal');
    }

    public function storeProjectProposal(Request $request)
    {
        DB::table('project_proposals')->insert([
            'student_id'           => Auth::user()->student_id,
            'project_title'        => $request->project_title,
            'project_description'  => $request->project_description,
            'project_objectives'   => $request->project_objectives,
            'project_requirements' => $request->project_requirements,
            'submitted_at'         => now(),
        ]);
        return back()->with('success', 'تم حفظ مقترح المشروع بنجاح');
    }

    public function storeProjectData(Request $request)
    {
        $projectId = DB::table('graduation_projects')->insertGetId([
            'project_title'        => $request->project_title,
            'project_description'  => $request->project_description,
            'project_objectives'   => $request->project_objectives,
            'project_requirements' => $request->project_requirements,
            'supervisor_name'      => $request->supervisor_name,
            'supervisor_email'     => $request->supervisor_email,
            'submitted_at'         => now(),
        ]);

        if ($request->students && is_array($request->students)) {
            foreach ($request->students as $i => $student) {
                if (!empty($student['name'])) {
                    DB::table('graduation_project_students')->insert([
                        'project_id'      => $projectId,
                        'student_id'      => null,
                        'student_name'    => $student['name'],
                        'student_email'   => $student['email'] ?? null,
                        'student_faculty' => $student['faculty'] ?? null,
                        'student_major'   => $student['major'] ?? null,
                        'student_order'   => $i + 1,
                    ]);
                }
            }
        }

        return back()->with('success', 'تم حفظ بيانات مشروع التخرج بنجاح');
    }

    public function storeProjectAgreement(Request $request)
    {
        $agreementId = DB::table('project_agreements')->insertGetId([
            'project_title'    => $request->project_title,
            'supervisor_name'  => $request->supervisor_name,
            'supervisor_email' => $request->supervisor_email,
            'meeting_time'     => $request->meeting_time,
            'meeting_day'      => $request->meeting_day,
            'status'           => 'pending',
            'signed_at'        => now(),
        ]);

        if ($request->students && is_array($request->students)) {
            foreach ($request->students as $i => $student) {
                if (!empty($student['name'])) {
                    DB::table('project_agreement_students')->insert([
                        'agreement_id'    => $agreementId,
                        'student_name'    => $student['name'],
                        'student_faculty' => $student['faculty'] ?? null,
                        'student_major'   => $student['major'] ?? null,
                        'student_email'   => $student['email'] ?? null,
                        'student_order'   => $i + 1,
                    ]);
                }
            }
        }

        return back()->with('success', 'تم حفظ اتفاقية المشروع بنجاح');
    }

    public function storeProjectMeeting(Request $request)
    {
        $meetingId = DB::table('project_meetings')->insertGetId([
            'project_title'           => $request->project_title,
            'meeting_number'          => $request->meeting_number,
            'meeting_date'            => $request->meeting_date,
            'tasks_completed_percent' => $request->tasks_percent,
            'supervisor'              => $request->supervisor_signature,
            'head_of_department'      => $request->hod_signature,
        ]);

        if ($request->done_tasks && is_array($request->done_tasks)) {
            foreach ($request->done_tasks as $i => $task) {
                if (!empty($task)) {
                    DB::table('meeting_accomplished_tasks')->insert([
                        'meeting_id'       => $meetingId,
                        'task_description' => $task,
                        'task_order'       => $i + 1,
                    ]);
                }
            }
        }

        if ($request->next_tasks && is_array($request->next_tasks)) {
            foreach ($request->next_tasks as $i => $task) {
                if (!empty($task)) {
                    DB::table('meeting_expected_tasks')->insert([
                        'meeting_id'       => $meetingId,
                        'task_description' => $task,
                        'task_order'       => $i + 1,
                    ]);
                }
            }
        }

        return back()->with('success', 'تم حفظ محضر الاجتماع بنجاح');
    }

    public function training()
    {
        return view('training');
    }

    public function trainingPlan()
    {
        return view('training.plan');
    }

    public function weeklyReport()
    {
        return view('training.weekly-report');
    }

    public function storeWeeklyReport(Request $request)
    {
        $reportId = DB::table('weekly_reports')->insertGetId([
            'student_id'            => Auth::user()->student_id,
            'student_name'          => $request->student_name,
            'student_number'        => $request->student_number,
            'training_organization' => $request->training_organization,
            'report_number'         => $request->report_number,
            'report_date'           => $request->report_date,
            'supervisor'            => $request->supervisor,
            'head_of_department'    => $request->head_of_department,
            'submitted_at'          => now(),
        ]);

        if ($request->tasks && is_array($request->tasks)) {
            foreach ($request->tasks as $i => $task) {
                if (!empty($task)) {
                    DB::table('training_tasks')->insert([
                        'report_id'        => $reportId,
                        'task_description' => $task,
                        'task_order'       => $i + 1,
                    ]);
                }
            }
        }

        return redirect()->route('doctor.dashboard')->with('success', 'تم إرسال التقرير الأسبوعي بنجاح');
    }

    public function absence()
    {
        return view('lectures.absence');
    }

    public function freeCourse()
    {
        return view('lectures.free-course');
    }

    public function gradeReview()
    {
        
        return view('lectures.review-mark');
    }

    public function academicRequest()
    {
        return view('lectures.academic-request');
    }

    public function storeAbsence(Request $request)
    {
        $path = null;
        if ($request->hasFile('attachment')) {
            $path = $request->file('attachment')->store('absences', 'public');
        }

        DB::table('absence_excuses')->insert([
            'student_id'      => Auth::user()->student_id,
            'day_of_week'     => $request->day,
            'absence_date'    => $request->date,
            'reason'          => $request->reason,
            'attachment_path' => $path,
            'status'          => 'pending',
            'submitted_at'    => now(),
        ]);

        return back()->with('success', 'تم إرسال طلب الاعتذار بنجاح');
    }

    public function storeFreeCourse(Request $request)
    {
        DB::table('free_course_requests')->insert([
            'student_id'       => Auth::user()->student_id,
            'student_name'     => $request->student_name,
            'student_number'   => $request->student_id,
            'college'          => $request->college,
            'major'            => $request->major,
            'course_name'      => $request->course_name,
            'course_number'    => $request->course_number,
            'line_number'      => $request->line_number,
            'course_weight'    => $request->course_weight,
            'request_date'     => $request->date,
            'academic_advisor' => $request->advisor_name,
            'department_head'  => $request->head_of_department,
            'status'           => 'pending',
            'submitted_at'     => now(),
        ]);

        return back()->with('success', 'تم إرسال طلب المادة الحرة بنجاح');
    }

    public function storeGradeReview(Request $request)
    {
        DB::table('grade_review_requests')->insert([
            'student_id'          => Auth::user()->student_id,
            'semester'            => $request->semester,
            'academic_year'       => $request->academic_year,
            'course_name'         => $request->course_name,
            'course_number'       => $request->course_no,
            'section_number'      => $request->section_no,
            'before_mark'         => $request->before_mark,
            'modification_reason' => $request->reason,
            'teacher_name'        => $request->teacher_name,
            'status'              => 'pending',
            'submitted_at'        => now(),
        ]);

        return redirect()->route('doctor.dashboard')->with('success', 'تم إرسال طلب مراجعة العلامة بنجاح');
    }
}
