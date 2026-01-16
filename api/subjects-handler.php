<?php

define('API_HANDLER', true);

require_once __DIR__ . '/../init.php';

requireLogin();

$action = $_GET['action'] ?? $_POST['action'] ?? '';
$controller = new SubjectController();

try {
    switch ($action) {
        case 'getAllSubjects':
            $subjects = $controller->getAllSubjects();
            jsonSuccess(['subjects' => $subjects]);
            break;
            
        case 'getSubject':
            $id = getParam('id', 'GET', 0);
            $subject = $controller->getSubject($id);
            jsonSuccess(['subject' => $subject]);
            break;
            
        case 'getProfessorSubjects':
            requireRole(ROLE_PROFESSOR);
            $subjects = $controller->getProfessorSubjects($_SESSION['user_id']);
            
            $subjectModel = new Subject();
            foreach ($subjects as &$subject) {
                $subject['enrolled_count'] = $subjectModel->getEnrolledStudentsCount($subject['id']);
            }
            
            jsonSuccess(['subjects' => $subjects]);
            break;
            
        case 'getStudentSubjects':
            requireRole(ROLE_STUDENT);
            $subjects = $controller->getStudentSubjects($_SESSION['user_id']);
            jsonSuccess(['subjects' => $subjects]);
            break;
            
        case 'createSubject':
            requireRole(ROLE_PROFESSOR);
            
            $title = requireParam('title');
            $code = requireParam('code');
            $description = getParam('description', 'POST', '');
            
            $result = $controller->createSubject($title, $code, $description, $_SESSION['user_id']);
            jsonSuccess($result);
            break;
            
        case 'updateSubject':
            requireRole(ROLE_PROFESSOR);
            
            $id = requireParam('subject_id');
            $title = requireParam('title');
            $code = requireParam('code');
            $description = getParam('description', 'POST', '');
            
            $result = $controller->updateSubject($id, $title, $code, $description);
            jsonSuccess($result);
            break;
            
        case 'deleteSubject':
            requireRole(ROLE_PROFESSOR);
            
            $id = requireParam('subject_id');
            $result = $controller->deleteSubject($id);
            jsonSuccess($result);
            break;
            
        case 'enrollInSubject':
            requireRole(ROLE_STUDENT);
            
            $subjectId = requireParam('subject_id');
            $result = $controller->enrollStudent($_SESSION['user_id'], $subjectId);
            jsonSuccess($result);
            break;
            
        case 'searchSubjects':
            $keyword = getParam('keyword', 'GET', '');
            $subjects = $controller->searchSubjects($keyword);
            jsonSuccess(['subjects' => $subjects]);
            break;
            
        case 'logout':
            session_destroy();
            header('Location: ' . BASE_URL . '/views/login.php');
            exit();
            break;
            
        default:
            jsonError('Invalid action', 404);
    }
} catch (Exception $e) {
    handleApiError($e);
}