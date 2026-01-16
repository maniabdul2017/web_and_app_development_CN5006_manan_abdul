<?php
define('API_HANDLER', true);

require_once __DIR__ . '/../init.php';

requireLogin();

$action = $_GET['action'] ?? '';
$assignmentController = new AssignmentController();

try {
    switch ($action) {
        case 'getStudentAssignments':
            requireRole(ROLE_STUDENT);
            $assignments = $assignmentController->getStudentAssignments($_SESSION['user_id']);
            jsonSuccess(['assignments' => $assignments]);
            break;
            
        case 'getSubjectAssignments':
            requireRole(ROLE_PROFESSOR);
            $subjectId = getParam('subject_id', 'GET', 0);
            
            verifySubjectOwnership($subjectId, $_SESSION['user_id']);
            
            $assignments = $assignmentController->getSubjectAssignments($subjectId);
            jsonSuccess(['assignments' => $assignments]);
            break;
            
        case 'getAssignment':
            $id = getParam('id', 'GET', 0);
            $studentId = hasRole(ROLE_STUDENT) ? $_SESSION['user_id'] : null;
            $assignment = $assignmentController->getAssignment($id, $studentId);
            
            if ($assignment) {
                jsonSuccess(['assignment' => $assignment]);
            } else {
                jsonError('Assignment not found', 404);
            }
            break;
            
        case 'createAssignment':
            requireRole(ROLE_PROFESSOR);
            
            $subjectId = requireParam('subject_id');
            $topicId = getParam('topic_id', 'POST', null);
            $title = requireParam('title');
            $description = getParam('description', 'POST', '');
            $dueDate = requireParam('due_date');
            
            verifySubjectOwnership($subjectId, $_SESSION['user_id']);
            
            if ($topicId) {
                verifyTopicOwnership($topicId, $subjectId);
            }
            
            $result = $assignmentController->createAssignment($subjectId, $topicId, $title, $description, $dueDate);
            jsonSuccess($result);
            break;
            
        case 'updateAssignment':
            requireRole(ROLE_PROFESSOR);
            
            $id = requireParam('assignment_id');
            $topicId = getParam('topic_id', 'POST', null);
            $title = requireParam('title');
            $description = getParam('description', 'POST', '');
            $dueDate = requireParam('due_date');
            $assignment = verifyAssignmentOwnership($id, $_SESSION['user_id']);
            
            if ($topicId) {
                verifyTopicOwnership($topicId, $assignment['subject_id']);
            }
            
            $result = $assignmentController->updateAssignment($id, $assignment['subject_id'], $topicId, $title, $description, $dueDate);
            jsonSuccess($result);
            break;
            
        default:
            jsonError('Invalid action', 404);
    }
} catch (Exception $e) {
    handleApiError($e);
}