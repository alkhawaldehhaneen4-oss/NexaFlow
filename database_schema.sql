-- =====================================================
-- قاعدة بيانات نظام إدارة النماذج (FMS)
-- Form Management System Database Schema
-- =====================================================

-- إنشاء قاعدة البيانات
CREATE DATABASE IF NOT EXISTS fms_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE fms_db;

-- =====================================================
-- 1. جدول المستخدمين (تسجيل الدخول)
-- =====================================================
CREATE TABLE users (
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    student_id VARCHAR(20) UNIQUE NOT NULL COMMENT 'الرقم الجامعي',
    password_hash VARCHAR(255) NOT NULL COMMENT 'كلمة المرور المشفرة',
    user_type ENUM('student', 'admin', 'supervisor') DEFAULT 'student',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_student_id (student_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 2. جدول بيانات الطلاب الأساسية
-- =====================================================
CREATE TABLE students (
    student_id VARCHAR(20) PRIMARY KEY COMMENT 'الرقم الجامعي',
    full_name VARCHAR(200) NOT NULL COMMENT 'الاسم الكامل',
    email VARCHAR(150) COMMENT 'البريد الإلكتروني',
    college VARCHAR(150) COMMENT 'الكلية',
    major VARCHAR(150) COMMENT 'التخصص',
    phone VARCHAR(20) COMMENT 'رقم الهاتف',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(student_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 3. جدول مقترحات المشاريع
-- =====================================================
CREATE TABLE project_proposals (
    proposal_id INT PRIMARY KEY AUTO_INCREMENT,
    student_id VARCHAR(20) NOT NULL COMMENT 'الرقم الجامعي للطالب',
    project_title VARCHAR(500) NOT NULL COMMENT 'عنوان المشروع',
    project_description TEXT COMMENT 'وصف المشروع',
    project_objectives TEXT COMMENT 'أهداف المشروع',
    project_requirements TEXT COMMENT 'متطلبات المشروع',
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    reviewed_at TIMESTAMP NULL,
    FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE,
    INDEX idx_student_id (student_id),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 4. جدول بيانات مشاريع التخرج
-- =====================================================
CREATE TABLE graduation_projects (
    project_id INT PRIMARY KEY AUTO_INCREMENT,
    project_title VARCHAR(500) NOT NULL COMMENT 'عنوان المشروع',
    project_description TEXT COMMENT 'وصف المشروع',
    project_objectives TEXT COMMENT 'أهداف المشروع',
    project_requirements TEXT COMMENT 'متطلبات المشروع',
    supervisor_name VARCHAR(200) NOT NULL COMMENT 'اسم المشرف',
    supervisor_email VARCHAR(150) COMMENT 'بريد المشرف',
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_supervisor (supervisor_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- جدول تفاصيل الطلاب في مشاريع التخرج (Many-to-Many)
CREATE TABLE graduation_project_students (
    id INT PRIMARY KEY AUTO_INCREMENT,
    project_id INT NOT NULL,
    student_id VARCHAR(20) NOT NULL,
    student_name VARCHAR(200) NOT NULL COMMENT 'اسم الطالب',
    student_email VARCHAR(150) COMMENT 'بريد الطالب',
    student_order TINYINT COMMENT 'ترتيب الطالب (1, 2, 3)',
    FOREIGN KEY (project_id) REFERENCES graduation_projects(project_id) ON DELETE CASCADE,
    INDEX idx_project_id (project_id),
    INDEX idx_student_id (student_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 5. جدول اتفاقيات المشاريع
-- =====================================================
CREATE TABLE project_agreements (
    agreement_id INT PRIMARY KEY AUTO_INCREMENT,
    project_title VARCHAR(500) NOT NULL COMMENT 'عنوان المشروع',
    supervisor_name VARCHAR(200) NOT NULL COMMENT 'اسم المشرف',
    supervisor_email VARCHAR(150) COMMENT 'بريد المشرف',
    meeting_time VARCHAR(50) COMMENT 'وقت الاجتماع الأسبوعي',
    meeting_day ENUM('Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday') COMMENT 'يوم الاجتماع',
    status ENUM('pending', 'signed', 'approved') DEFAULT 'pending',
    signed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_supervisor (supervisor_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- جدول الطلاب في اتفاقيات المشاريع
CREATE TABLE project_agreement_students (
    id INT PRIMARY KEY AUTO_INCREMENT,
    agreement_id INT NOT NULL,
    student_name VARCHAR(200) NOT NULL COMMENT 'اسم الطالب',
    student_faculty VARCHAR(200) COMMENT 'الكلية',
    student_major VARCHAR(200) COMMENT 'التخصص',
    student_email VARCHAR(150) COMMENT 'بريد الطالب',
    student_order TINYINT COMMENT 'ترتيب الطالب (1, 2, 3)',
    FOREIGN KEY (agreement_id) REFERENCES project_agreements(agreement_id) ON DELETE CASCADE,
    INDEX idx_agreement_id (agreement_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 6. جدول اجتماعات المشاريع
-- =====================================================
CREATE TABLE project_meetings (
    meeting_id INT PRIMARY KEY AUTO_INCREMENT,
    project_title VARCHAR(500) NOT NULL COMMENT 'عنوان المشروع',
    meeting_number INT NOT NULL COMMENT 'رقم الاجتماع',
    meeting_date DATE NOT NULL COMMENT 'تاريخ الاجتماع',
    tasks_completed_percent INT COMMENT 'نسبة إنجاز المهام (%)',
    supervisor VARCHAR(200) COMMENT 'اسم المشرف',
    head_of_department VARCHAR(200) COMMENT 'رئيس القسم',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_project_title (project_title(255)),
    INDEX idx_meeting_date (meeting_date),
    UNIQUE KEY unique_meeting (project_title(255), meeting_number)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- جدول المهام المنجزة في الاجتماعات
CREATE TABLE meeting_accomplished_tasks (
    task_id INT PRIMARY KEY AUTO_INCREMENT,
    meeting_id INT NOT NULL,
    task_description TEXT NOT NULL COMMENT 'وصف المهمة المنجزة',
    task_order TINYINT COMMENT 'ترتيب المهمة (1-4)',
    FOREIGN KEY (meeting_id) REFERENCES project_meetings(meeting_id) ON DELETE CASCADE,
    INDEX idx_meeting_id (meeting_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- جدول المهام المتوقعة في الاجتماعات
CREATE TABLE meeting_expected_tasks (
    task_id INT PRIMARY KEY AUTO_INCREMENT,
    meeting_id INT NOT NULL,
    task_description TEXT NOT NULL COMMENT 'وصف المهمة المتوقعة',
    task_order TINYINT COMMENT 'ترتيب المهمة (1-4)',
    FOREIGN KEY (meeting_id) REFERENCES project_meetings(meeting_id) ON DELETE CASCADE,
    INDEX idx_meeting_id (meeting_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 7. جدول التقارير الأسبوعية (Training Reports)
-- =====================================================
CREATE TABLE weekly_reports (
    report_id INT PRIMARY KEY AUTO_INCREMENT,
    student_id VARCHAR(20) COMMENT 'الرقم الجامعي',
    student_name VARCHAR(200) NOT NULL COMMENT 'اسم الطالب',
    student_number VARCHAR(50) COMMENT 'رقم الطالب',
    training_organization VARCHAR(300) COMMENT 'مؤسسة التدريب',
    report_number INT NOT NULL COMMENT 'رقم التقرير',
    report_date DATE NOT NULL COMMENT 'تاريخ التقرير',
    supervisor VARCHAR(200) COMMENT 'المشرف',
    head_of_department VARCHAR(200) COMMENT 'رئيس القسم',
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE SET NULL,
    INDEX idx_student_id (student_id),
    INDEX idx_report_date (report_date),
    UNIQUE KEY unique_report (student_id, report_number)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- جدول مهام التدريب المنجزة
CREATE TABLE training_tasks (
    task_id INT PRIMARY KEY AUTO_INCREMENT,
    report_id INT NOT NULL,
    task_description TEXT NOT NULL COMMENT 'وصف المهمة',
    task_order TINYINT COMMENT 'ترتيب المهمة (1-7)',
    FOREIGN KEY (report_id) REFERENCES weekly_reports(report_id) ON DELETE CASCADE,
    INDEX idx_report_id (report_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 8. جدول أعذار الغياب
-- =====================================================
CREATE TABLE absence_excuses (
    excuse_id INT PRIMARY KEY AUTO_INCREMENT,
    student_id VARCHAR(20) NOT NULL COMMENT 'الرقم الجامعي',
    day_of_week ENUM('الأحد', 'الإثنين', 'الثلاثاء', 'الأربعاء', 'الخميس') NOT NULL COMMENT 'يوم الأسبوع',
    absence_date DATE NOT NULL COMMENT 'تاريخ الغياب',
    reason TEXT COMMENT 'سبب الغياب',
    attachment_path VARCHAR(500) COMMENT 'مسار الملف المرفق (صورة)',
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    reviewed_at TIMESTAMP NULL,
    FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE,
    INDEX idx_student_id (student_id),
    INDEX idx_absence_date (absence_date),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 9. جدول طلبات المادة الحرة
-- =====================================================
CREATE TABLE free_course_requests (
    request_id INT PRIMARY KEY AUTO_INCREMENT,
    student_id VARCHAR(20) COMMENT 'الرقم الجامعي',
    student_name VARCHAR(200) NOT NULL COMMENT 'اسم الطالب',
    student_number VARCHAR(50) COMMENT 'رقم الطالب',
    college VARCHAR(200) NOT NULL COMMENT 'الكلية',
    major VARCHAR(200) NOT NULL COMMENT 'التخصص',
    course_name VARCHAR(300) NOT NULL COMMENT 'اسم المادة الحرة',
    course_number VARCHAR(50) COMMENT 'رقم المادة',
    line_number VARCHAR(50) COMMENT 'رقم السطر',
    course_weight TINYINT COMMENT 'وزن المادة (1-4)',
    request_date DATE NOT NULL COMMENT 'تاريخ الطلب',
    academic_advisor VARCHAR(200) COMMENT 'المرشد الأكاديمي',
    department_head VARCHAR(200) COMMENT 'رئيس القسم',
    status ENUM('pending', 'advisor_approved', 'head_approved', 'rejected') DEFAULT 'pending',
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    advisor_approved_at TIMESTAMP NULL,
    head_approved_at TIMESTAMP NULL,
    FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE SET NULL,
    INDEX idx_student_id (student_id),
    INDEX idx_status (status),
    INDEX idx_request_date (request_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 10. جدول طلبات مراجعة العلامات
-- =====================================================
CREATE TABLE grade_review_requests (
    review_id INT PRIMARY KEY AUTO_INCREMENT,
    student_id VARCHAR(20) COMMENT 'الرقم الجامعي',
    semester ENUM('الأول', 'الثاني', 'الصيفي') NOT NULL COMMENT 'الفصل الدراسي',
    academic_year VARCHAR(20) COMMENT 'العام الدراسي',
    course_name VARCHAR(300) NOT NULL COMMENT 'اسم المادة',
    course_number VARCHAR(50) COMMENT 'رقم المادة',
    section_number VARCHAR(50) COMMENT 'رقم الشعبة',
    before_mark VARCHAR(20) COMMENT 'العلامة قبل المراجعة',
    -- العلامات قبل التعديل
    before_first_exam DECIMAL(5,2) COMMENT 'الامتحان الأول',
    before_second_exam DECIMAL(5,2) COMMENT 'الامتحان الثاني',
    before_participation DECIMAL(5,2) COMMENT 'المشاركة',
    before_final_exam DECIMAL(5,2) COMMENT 'الامتحان النهائي',
    before_total_numeric DECIMAL(5,2) COMMENT 'المجموع (رقمًا)',
    before_total_textual VARCHAR(50) COMMENT 'المجموع (كتابة)',
    -- مبرر التعديل
    modification_reason TEXT COMMENT 'مبرر التعديل',
    -- العلامات بعد التعديل
    after_first_exam DECIMAL(5,2) COMMENT 'الامتحان الأول',
    after_second_exam DECIMAL(5,2) COMMENT 'الامتحان الثاني',
    after_participation DECIMAL(5,2) COMMENT 'المشاركة',
    after_final_exam DECIMAL(5,2) COMMENT 'الامتحان النهائي',
    after_total_numeric DECIMAL(5,2) COMMENT 'المجموع (رقمًا)',
    after_total_textual VARCHAR(50) COMMENT 'المجموع (كتابة)',
    teacher_name VARCHAR(200) COMMENT 'اسم مدرس المادة',
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    reviewed_at TIMESTAMP NULL,
    FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE SET NULL,
    INDEX idx_student_id (student_id),
    INDEX idx_course (course_name(255)),
    INDEX idx_status (status),
    INDEX idx_submitted_at (submitted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- جداول إضافية للبيانات المرجعية (اختيارية)
-- =====================================================

-- جدول الكليات
CREATE TABLE colleges (
    college_id INT PRIMARY KEY AUTO_INCREMENT,
    college_name_ar VARCHAR(200) UNIQUE NOT NULL COMMENT 'اسم الكلية بالعربية',
    college_name_en VARCHAR(200) COMMENT 'اسم الكلية بالإنجليزية',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- جدول التخصصات
CREATE TABLE majors (
    major_id INT PRIMARY KEY AUTO_INCREMENT,
    college_id INT NOT NULL,
    major_name_ar VARCHAR(200) NOT NULL COMMENT 'اسم التخصص بالعربية',
    major_name_en VARCHAR(200) COMMENT 'اسم التخصص بالإنجليزية',
    FOREIGN KEY (college_id) REFERENCES colleges(college_id) ON DELETE CASCADE,
    INDEX idx_college_id (college_id),
    UNIQUE KEY unique_major (college_id, major_name_ar)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- إضافة بيانات أولية للكليات والتخصصات (اختياري)
-- =====================================================

-- يمكن إضافة البيانات من خلال INSERT statements لاحقاً

-- =====================================================
-- نهاية الملف
-- =====================================================