<?php

class AssignmentController extends BaseController {
    private $assignmentModel;
    private $submissionModel;
    
    public function __construct() {
        $this->assignmentModel = new Assignment();
        $this->submissionModel = new Submission();
    }
    
    public function getStudentAssignments($studentId) {
        $studentId = (int)$studentId;
        
        $assignments = $this->assignmentModel->getAssignmentsForStudent($studentId);
        return $assignments;
    }
    
    public function getSubjectAssignments($subjectId) {
        $subjectId = (int)$subjectId;
        
        $assignments = $this->assignmentModel->getAssignmentsBySubject($subjectId);
        return $assignments;
    }
    
    public function getAssignment($id, $studentId = null) {
        $id = (int)$id;
        $studentId = $studentId ? (int)$studentId : null;
        
        $assignment = $this->assignmentModel->getAssignmentDetails($id);
        
        if ($assignment && $studentId) {
            $submission = $this->submissionModel->getSubmission($id, $studentId);
            $assignment['submission'] = $submission ?: null;
        }
        
        return $assignment;
    }
    
    public function createAssignment($subjectId, $topicId, $title, $description, $dueDate) {
        $subjectId = (int)$subjectId;
        $topicId = $topicId ? (int)$topicId : null;
        $title = $this->sanitize($title);
        $description = $this->sanitize($description);
        $dueDate = $this->sanitize($dueDate);
        
        if (empty($title)) {
            return ['success' => false, 'message' => 'Title is required'];
        }
        
        if (empty($dueDate)) {
            return ['success' => false, 'message' => 'Due date is required'];
        }
        
        if (!strtotime($dueDate)) {
            return ['success' => false, 'message' => 'Invalid date format'];
        }
        
        $assignmentId = $this->assignmentModel->createAssignment($subjectId, $topicId, $title, $description, $dueDate);
        
        if ($assignmentId) {
            return [
                'success' => true, 
                'message' => 'Assignment created successfully', 
                'assignment_id' => $assignmentId
            ];
        }
        
        return ['success' => false, 'message' => 'Failed to create assignment'];
    }
    
    public function updateAssignment($id, $subjectId, $topicId, $title, $description, $dueDate) {
        $id = (int)$id;
        $subjectId = (int)$subjectId;
        $topicId = $topicId ? (int)$topicId : null;
        $title = $this->sanitize($title);
        $description = $this->sanitize($description);
        $dueDate = $this->sanitize($dueDate);
        
        if (empty($title)) {
            return ['success' => false, 'message' => 'Title is required'];
        }
        
        if (empty($dueDate)) {
            return ['success' => false, 'message' => 'Due date is required'];
        }
        
        if (!strtotime($dueDate)) {
            return ['success' => false, 'message' => 'Invalid date format'];
        }
        $result = $this->assignmentModel->updateAssignment($id, $subjectId, $topicId, $title, $description, $dueDate);
        
        if ($result) {
            return ['success' => true, 'message' => 'Assignment updated successfully'];
        }
        
        return ['success' => false, 'message' => 'Failed to update assignment'];
    }
    
    public function getPendingAssignments($studentId) {
        $studentId = (int)$studentId;
        $assignments = $this->assignmentModel->getPendingAssignmentsForStudent($studentId);
        return $assignments;
    }
}