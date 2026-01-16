<?php
define('API_HANDLER', true);

require_once __DIR__ . '/../init.php';

requireLogin();

$action = $_GET['action'] ?? $_POST['action'] ?? '';
$controller = new SubmissionController();

try {
    switch ($action) {
        case 'submitAssignment':
            requireRole(ROLE_STUDENT);
            
            $assignmentId = requireParam('assignment_id');
            $submissionText = getParam('submission_text', 'POST', '');
            $hasFile = (getParam('file_uploaded', 'POST', '0') === '1');
            
            $result = $controller->submitAssignment($assignmentId, $_SESSION['user_id'], $submissionText, $hasFile);
            jsonSuccess($result);
            break;
            
        case 'getSubmission':
            $id = getParam('id', 'GET', 0);
            $submission = $controller->getSubmission($id);
            
            if ($submission) {
                jsonSuccess(['submission' => $submission]);
            } else {
                jsonError('Submission not found', 404);
            }
            break;
            
        case 'getAssignmentSubmissions':
            requireRole(ROLE_PROFESSOR);
            
            $assignmentId = getParam('assignment_id', 'GET', 0);
            $submissions = $controller->getAssignmentSubmissions($assignmentId);
            jsonSuccess(['submissions' => $submissions]);
            break;
            
        case 'getStudentSubmissions':
            requireRole(ROLE_STUDENT);
            $submissions = $controller->getStudentSubmissions($_SESSION['user_id']);
            jsonSuccess(['submissions' => $submissions]);
            break;
            
        case 'getGradedSubmissions':
            requireRole(ROLE_STUDENT);
            $submissions = $controller->getGradedSubmissions($_SESSION['user_id']);
            jsonSuccess(['submissions' => $submissions]);
            break;
            
        case 'gradeSubmission':
            requireRole(ROLE_PROFESSOR);
            
            $submissionId = requireParam('submission_id');
            $grade = validateGrade(requireParam('grade'));
            $feedback = getParam('feedback', 'POST', null);
            
            $result = $controller->gradeSubmission($submissionId, $grade, $feedback);
            jsonSuccess($result);
            break;
            
        case 'getUngradedSubmissions':
            requireRole(ROLE_PROFESSOR);
            
            $subjectId = getParam('subject_id', 'GET', null);
            $submissions = $controller->getUngradedSubmissions($subjectId);
            jsonSuccess(['submissions' => $submissions]);
            break;
            
        case 'getStudentStatistics':
            requireRole(ROLE_STUDENT);
            $statistics = $controller->getStudentStatistics($_SESSION['user_id']);
            jsonSuccess(['statistics' => $statistics]);
            break;
            
        case 'getGradedSubmissionsForProfessor':
            requireRole(ROLE_PROFESSOR);
            
            $subjectId = getParam('subject_id', 'GET', null);
            $submissions = $controller->getGradedSubmissionsForProfessor($subjectId);
            jsonSuccess(['submissions' => $submissions]);
            break;

        case 'getAllSubmissionsForProfessor':
            requireRole(ROLE_PROFESSOR);
            
            $subjectId = getParam('subject_id', 'GET', null);
            $submissions = $controller->getAllSubmissions($subjectId);
            jsonSuccess(['submissions' => $submissions]);
            break;
            
        default:
            jsonError('Invalid action', 404);
    }
} catch (Exception $e) {
    handleApiError($e);
}