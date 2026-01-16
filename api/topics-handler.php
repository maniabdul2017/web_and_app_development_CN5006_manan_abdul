<?php

define('API_HANDLER', true);

require_once __DIR__ . '/../init.php';

requireLogin();

$action = $_GET['action'] ?? $_POST['action'] ?? '';
$controller = new TopicController();

try {
    switch ($action) {
        case 'getSubjectTopics':
            $subjectId = getParam('subject_id', 'GET', 0);
            $topics = $controller->getSubjectTopics($subjectId);
            jsonSuccess(['topics' => $topics]);
            break;
            
        case 'getGeneralAssignments':
            $subjectId = getParam('subject_id', 'GET', 0);
            $assignments = $controller->getGeneralAssignments($subjectId);
            jsonSuccess(['assignments' => $assignments]);
            break;
            
        case 'getTopicDetails':
            $topicId = getParam('topic_id', 'GET', 0);
            $topic = $controller->getTopicDetails($topicId);
            
            if ($topic) {
                jsonSuccess(['topic' => $topic]);
            } else {
                jsonError('Topic not found', 404);
            }
            break;
            
        case 'createTopic':
            requireRole(ROLE_PROFESSOR);
            
            $subjectId = requireParam('subject_id');
            $title = requireParam('title');
            $description = getParam('description', 'POST', null);
            $orderNum = getParam('order_num', 'POST', 0);
            $content = getParam('content', 'POST', null);
            
            verifySubjectOwnership($subjectId, $_SESSION['user_id']);
            
            $result = $controller->createTopic($subjectId, $title, $description, $orderNum, $content);
            jsonSuccess($result);
            break;
            
        case 'updateTopic':
            requireRole(ROLE_PROFESSOR);
            
            $id = requireParam('topic_id');
            $title = requireParam('title');
            $description = getParam('description', 'POST', null);
            $orderNum = getParam('order_num', 'POST', null);
            $content = getParam('content', 'POST', null);
            
            $topicModel = new Topic();
            $topic = $topicModel->findById($id);
            
            if (!$topic) {
                jsonError('Topic not found', 404);
            }
            
            verifySubjectOwnership($topic['subject_id'], $_SESSION['user_id']);
            
            $result = $controller->updateTopic($id, $title, $description, $orderNum, $content);
            jsonSuccess($result);
            break;
        default:
            jsonError('Invalid action', 404);
    }
} catch (Exception $e) {
    handleApiError($e);
}