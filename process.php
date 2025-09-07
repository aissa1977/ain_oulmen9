<?php
session_start();
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['form_type'])) {
        $form_type = sanitize_input($_POST['form_type']);
        
        switch ($form_type) {
            case 'teacher':
                process_teacher_form();
                break;
            case 'school':
                process_school_form();
                break;
            case 'admin_login':
                process_admin_login();
                break;
            default:
                echo json_encode(['success' => false, 'message' => 'نوع النموذج غير معروف']);
                break;
        }
    }
}

function process_teacher_form() {
    global $conn;
    
    // جمع البيانات من النموذج
    $data = [
        'last_name' => sanitize_input($_POST['lastName']),
        'first_name' => sanitize_input($_POST['firstName']),
        'birth_date' => sanitize_input($_POST['birthDate']),
        'birth_place' => sanitize_input($_POST['birthPlace']),
        'marital_status' => sanitize_input($_POST['maritalStatus']),
        'children_count' => intval($_POST['childrenCount']),
        'qualification' => sanitize_input($_POST['qualification']),
        'position' => sanitize_input($_POST['position']),
        'employment_date' => sanitize_input($_POST['employmentDate']),
        'last_inspection' => sanitize_input($_POST['lastInspection']),
        'score' => floatval($_POST['score']),
        'grade' => sanitize_input($_POST['grade']),
        'grade_date' => sanitize_input($_POST['gradeDate']),
        'assigned_group' => sanitize_input($_POST['assignedGroup']),
        'phone_number' => sanitize_input($_POST['phoneNumber']),
        'current_school' => sanitize_input($_POST['currentSchool']),
        'previous_school' => sanitize_input($_POST['previousSchool']),
        'previous_district' => sanitize_input($_POST['previousDistrict']),
        'submission_date' => date('Y-m-d H:i:s')
    ];
    
    // إدخال البيانات في قاعدة البيانات
    $sql = "INSERT INTO teachers (last_name, first_name, birth_date, birth_place, marital_status, children_count, qualification, position, employment_date, last_inspection, score, grade, grade_date, assigned_group, phone_number, current_school, previous_school, previous_district, submission_date) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssissssdssssssss", 
        $data['last_name'], $data['first_name'], $data['birth_date'], $data['birth_place'], 
        $data['marital_status'], $data['children_count'], $data['qualification'], 
        $data['position'], $data['employment_date'], $data['last_inspection'], 
        $data['score'], $data['grade'], $data['grade_date'], $data['assigned_group'], 
        $data['phone_number'], $data['current_school'], $data['previous_school'], 
        $data['previous_district'], $data['submission_date']
    );
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'تم حفظ بيانات الأستاذ بنجاح']);
    } else {
        echo json_encode(['success' => false, 'message' => 'حدث خطأ أثناء حفظ البيانات: ' . $conn->error]);
    }
    
    $stmt->close();
}

function process_school_form() {
    global $conn;
    
    $data = [
        'school_name' => sanitize_input($_POST['schoolName']),
        'director_name' => sanitize_input($_POST['directorName']),
        'assistant_director_name' => sanitize_input($_POST['assistantDirectorName']),
        'classrooms_count' => intval($_POST['classroomsCount']),
        'groups_count' => intval($_POST['groupsCount']),
        'prep_year_groups_count' => intval($_POST['prepYearGroupsCount']),
        'first_year_groups_count' => intval($_POST['firstYearGroupsCount']),
        'second_year_groups_count' => intval($_POST['secondYearGroupsCount']),
        'third_year_groups_count' => intval($_POST['thirdYearGroupsCount']),
        'fourth_year_groups_count' => intval($_POST['fourthYearGroupsCount']),
        'fifth_year_groups_count' => intval($_POST['fifthYearGroupsCount']),
        'shift_system' => sanitize_input($_POST['shiftSystem']),
        'arabic_teachers_count' => intval($_POST['arabicTeachersCount']),
        'arabic_teachers_male_count' => intval($_POST['arabicTeachersMaleCount']),
        'french_teachers_count' => intval($_POST['frenchTeachersCount']),
        'french_teachers_male_count' => intval($_POST['frenchTeachersMaleCount']),
        'english_teachers_count' => intval($_POST['englishTeachersCount']),
        'english_teachers_male_count' => intval($_POST['englishTeachersMaleCount']),
        'pe_teachers_count' => intval($_POST['peTeachersCount']),
        'pe_teachers_male_count' => intval($_POST['peTeachersMaleCount']),
        'supervisors_count' => intval($_POST['supervisorsCount']),
        'supervisors_male_count' => intval($_POST['supervisorsMaleCount']),
        'prep_children_count' => intval($_POST['prepChildrenCount']),
        'prep_children_male_count' => intval($_POST['prepChildrenMaleCount']),
        'first_grade_students_count' => intval($_POST['firstGradeStudentsCount']),
        'first_grade_students_male_count' => intval($_POST['firstGradeStudentsMaleCount']),
        'second_grade_students_count' => intval($_POST['secondGradeStudentsCount']),
        'second_grade_students_male_count' => intval($_POST['secondGradeStudentsMaleCount']),
        'third_grade_students_count' => intval($_POST['thirdGradeStudentsCount']),
        'third_grade_students_male_count' => intval($_POST['thirdGradeStudentsMaleCount']),
        'fourth_grade_students_count' => intval($_POST['fourthGradeStudentsCount']),
        'fourth_grade_students_male_count' => intval($_POST['fourthGradeStudentsMaleCount']),
        'fifth_grade_students_count' => intval($_POST['fifthGradeStudentsCount']),
        'fifth_grade_students_male_count' => intval($_POST['fifthGradeStudentsMaleCount']),
        'total_students_count' => intval($_POST['totalStudentsCount']),
        'total_students_male_count' => intval($_POST['totalStudentsMaleCount']),
        'submission_date' => date('Y-m-d H:i:s')
    ];
    
    $sql = "INSERT INTO schools (school_name, director_name, assistant_director_name, classrooms_count, groups_count, prep_year_groups_count, first_year_groups_count, second_year_groups_count, third_year_groups_count, fourth_year_groups_count, fifth_year_groups_count, shift_system, arabic_teachers_count, arabic_teachers_male_count, french_teachers_count, french_teachers_male_count, english_teachers_count, english_teachers_male_count, pe_teachers_count, pe_teachers_male_count, supervisors_count, supervisors_male_count, prep_children_count, prep_children_male_count, first_grade_students_count, first_grade_students_male_count, second_grade_students_count, second_grade_students_male_count, third_grade_students_count, third_grade_students_male_count, fourth_grade_students_count, fourth_grade_students_male_count, fifth_grade_students_count, fifth_grade_students_male_count, total_students_count, total_students_male_count, submission_date) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssiiiiiiiisiiiiiiiiiiiiiiiiiiiiiiiiis", 
        $data['school_name'], $data['director_name'], $data['assistant_director_name'],
        $data['classrooms_count'], $data['groups_count'], $data['prep_year_groups_count'],
        $data['first_year_groups_count'], $data['second_year_groups_count'],
        $data['third_year_groups_count'], $data['fourth_year_groups_count'],
        $data['fifth_year_groups_count'], $data['shift_system'],
        $data['arabic_teachers_count'], $data['arabic_teachers_male_count'],
        $data['french_teachers_count'], $data['french_teachers_male_count'],
        $data['english_teachers_count'], $data['english_teachers_male_count'],
        $data['pe_teachers_count'], $data['pe_teachers_male_count'],
        $data['supervisors_count'], $data['supervisors_male_count'],
        $data['prep_children_count'], $data['prep_children_male_count'],
        $data['first_grade_students_count'], $data['first_grade_students_male_count'],
        $data['second_grade_students_count'], $data['second_grade_students_male_count'],
        $data['third_grade_students_count'], $data['third_grade_students_male_count'],
        $data['fourth_grade_students_count'], $data['fourth_grade_students_male_count'],
        $data['fifth_grade_students_count'], $data['fifth_grade_students_male_count'],
        $data['total_students_count'], $data['total_students_male_count'],
        $data['submission_date']
    );
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'تم حفظ بيانات المدرسة بنجاح']);
    } else {
        echo json_encode(['success' => false, 'message' => 'حدث خطأ أثناء حفظ البيانات: ' . $conn->error]);
    }
    
    $stmt->close();
}

function process_admin_login() {
    global $conn;
    
    $password = sanitize_input($_POST['adminPassword']);
    
    $sql = "SELECT * FROM admins WHERE username = 'admin'";
    $result = $conn->query($sql);
    
    if ($result->num_rows === 1) {
        $admin = $result->fetch_assoc();
        
        if (password_verify($password, $admin['password_hash'])) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $admin['id'];
            echo json_encode(['success' => true, 'message' => 'تم تسجيل الدخول بنجاح']);
        } else {
            echo json_encode(['success' => false, 'message' => 'كلمة المرور غير صحيحة']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'المسؤول غير موجود']);
    }
}
?>