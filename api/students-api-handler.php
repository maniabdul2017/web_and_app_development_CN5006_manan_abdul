<?php
define('API_HANDLER', true);

require_once __DIR__ . '/../init.php';
require_once __DIR__ . '/../controllers/StudentsController.php';

requireLogin();
requireRole(ROLE_PROFESSOR);

$action = $_GET['action'] ?? '';
$controller = new StudentsController();
$professorId = $_SESSION['user_id'];

try {
    switch ($action) {
        case 'getProfessorStudents':
            $subjectId = !empty($_GET['subject_id']) ? (int)$_GET['subject_id'] : null;
            $students = $controller->getProfessorStudents($professorId, $subjectId);
            jsonSuccess(['students' => $students]);
            break;
            
        case 'getSubjectStudents':
            $subjectId = requireParam('subject_id', 'GET');
            
            verifySubjectOwnership($subjectId, $professorId);
            
            $students = $controller->getSubjectStudents($subjectId, $professorId);
            jsonSuccess(['students' => $students]);
            break;
            
        case 'getStudentDetails':
            $studentId = requireParam('student_id', 'GET');
            
            $details = $controller->getStudentDetails($studentId, $professorId);
            
            if ($details) {
                jsonSuccess(['details' => $details]);
            } else {
                jsonError('Student not found or access denied', 404);
            }
            break;
            
        case 'updateFinalGrade':
            $enrollmentId = requireParam('enrollment_id');
            $finalGrade = requireParam('final_grade');
            $markCompleted = !empty($_POST['mark_completed']) && $_POST['mark_completed'] === '1';
            
            $finalGrade = validateGrade($finalGrade);
            
            verifyEnrollmentOwnership($enrollmentId, $professorId);
            
            $result = $controller->updateFinalGrade($enrollmentId, $finalGrade, $markCompleted);
            jsonSuccess($result);
            break;
            
        case 'recalculateFinalGrade':
            $studentId = requireParam('student_id');
            $subjectId = requireParam('subject_id');
            
            verifySubjectOwnership($subjectId, $professorId);
            
            $result = $controller->recalculateFinalGrade($studentId, $subjectId);
            jsonSuccess($result);
            break;
            
        case 'recalculateAllGrades':
            $subjectId = requireParam('subject_id');
            
            verifySubjectOwnership($subjectId, $professorId);
            
            $students = $controller->getSubjectStudents($subjectId, $professorId);
            $updated = 0;
            
            foreach ($students as $student) {
                $result = $controller->recalculateFinalGrade($student['student_id'], $subjectId);
                if ($result['success']) {
                    $updated++;
                }
            }
            
            jsonSuccess(['message' => "Recalculated grades for {$updated} students"]);
            break;
            
        default:
            jsonError('Invalid action', 404);
    }
} catch (Exception $e) {
    handleApiError($e);
}