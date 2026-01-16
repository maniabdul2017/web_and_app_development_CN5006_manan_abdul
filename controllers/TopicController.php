<?php

class TopicController extends BaseController {
    private $topicModel;
    private $assignmentModel;
    
    public function __construct() {
        $this->topicModel = new Topic();
        $this->assignmentModel = new Assignment();
    }

    public function getSubjectTopics($subjectId) {
        
        $subjectId = (int)$subjectId;
        
        if ($subjectId <= 0) {
            return [];
        }
        
        return $this->topicModel->getTopicsBySubject($subjectId);
    }

    public function getGeneralAssignments($subjectId) {
        
        $subjectId = (int)$subjectId;
        
        if ($subjectId <= 0) {
            return [];
        }
        
        return $this->assignmentModel->getGeneralAssignments($subjectId);
    }
    

    public function getTopicDetails($topicId) {
        
        $topicId = (int)$topicId;
        
        if ($topicId <= 0) {
            return null;
        }
        
        $topic = $this->topicModel->getTopicWithSubject($topicId);
        
        if ($topic) {
            $topic['assignments'] = $this->topicModel->getTopicAssignments($topicId);
        }
        
        return $topic;
    }
    

    public function createTopic($subjectId, $title, $description = null, $orderNum = 0, $content = null) {
        $subjectId = (int)$subjectId;
        $title = $this->sanitize($title);
        $description = $description ? $this->sanitize($description) : null;
        $orderNum = (int)$orderNum;
        $content = $content ? $this->sanitize($content) : null;
        
        
        if (empty(trim($title))) {
            return ['success' => false, 'message' => 'Topic title is required'];
        }
        
        if ($subjectId <= 0) {
            return ['success' => false, 'message' => 'Invalid subject ID'];
        }
        
        if ($orderNum === 0) {
            $orderNum = $this->topicModel->getNextOrderNum($subjectId);
        }
        
        $topicId = $this->topicModel->createTopic($subjectId, $title, $description, $orderNum, $content);
        
        if ($topicId) {
            return [
                'success' => true, 
                'message' => 'Topic created successfully', 
                'topic_id' => $topicId
            ];
        }
        
        return ['success' => false, 'message' => 'Failed to create topic'];
    }
    

    public function updateTopic($id, $title, $description = null, $orderNum = null, $content = null) {
        
        $id = (int)$id;
        $title = $this->sanitize($title);
        $description = $description ? $this->sanitize($description) : null;
        $orderNum = $orderNum !== null ? (int)$orderNum : null;
        $content = $content ? $this->sanitize($content) : null;
        
        if (empty(trim($title))) {
            return ['success' => false, 'message' => 'Topic title is required'];
        }
        
        if ($id <= 0) {
            return ['success' => false, 'message' => 'Invalid topic ID'];
        }
        $result = $this->topicModel->updateTopic($id, $title, $description, $orderNum, $content);
        if ($result) {
            return ['success' => true, 'message' => 'Topic updated successfully'];
        }
        
        return ['success' => false, 'message' => 'Failed to update topic'];
    }
    

    
}