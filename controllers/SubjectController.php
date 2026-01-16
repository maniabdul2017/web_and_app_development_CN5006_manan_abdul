<?php

class SubjectController extends BaseController {
    private $subjectModel;
    private $enrollmentModel;
    
    public function __construct() {
        $this->subjectModel = new Subject();
        $this->enrollmentModel = new Enrollment();
    }
    
    public function getAllSubjects() {
        $subjects = $this->subjectModel->getAllSubjects();
        return $subjects;
    }
    
    public function getSubject($id) {
        
        $id = (int)$id;
        
        if ($id <= 0) {
            return null;
        }
        
        $subject = $this->subjectModel->getSubjectWithProfessor($id);
        return $subject;
    }
    
    public function getProfessorSubjects($professorId) {
        
        $professorId = (int)$professorId;
        
        $subjects = $this->subjectModel->getSubjectsByProfessor($professorId);
        return $subjects;
    }
    
    public function getStudentSubjects($studentId) {
        
        $studentId = (int)$studentId;
        
        $subjects = $this->subjectModel->getSubjectsForStudent($studentId);
        return $subjects;
    }
    
    public function createSubject($title, $code, $description, $professorId) {
        
        $title = $this->sanitize($title);
        $code = $this->sanitize($code);
        $description = $this->sanitize($description);
        $professorId = (int)$professorId;
        
        
        if (empty($title)) {
            return ['success' => false, 'message' => 'Subject title is required'];
        }
        
        if (empty($code)) {
            return ['success' => false, 'message' => 'Subject code is required'];
        }
        
        
        if ($this->subjectModel->codeExists($code)) {
            return ['success' => false, 'message' => 'Subject code already exists'];
        }
        
        
        $subjectId = $this->subjectModel->createSubject($title, $code, $description, $professorId);
        
        if ($subjectId) {
            return [
                'success' => true, 
                'message' => 'Subject created successfully', 
                'subject_id' => $subjectId
            ];
        }
        
        return ['success' => false, 'message' => 'Failed to create subject'];
    }
    
    public function updateSubject($id, $title, $code, $description) {
        $id = (int)$id;
        $title = $this->sanitize($title);
        $code = $this->sanitize($code);
        $description = $this->sanitize($description);
        
        if (empty($title)) {
            return ['success' => false, 'message' => 'Subject title is required'];
        }
        
        if (empty($code)) {
            return ['success' => false, 'message' => 'Subject code is required'];
        }
        
        if ($this->subjectModel->codeExists($code, $id)) {
            return ['success' => false, 'message' => 'Subject code already exists'];
        }
        
        $result = $this->subjectModel->updateSubject($id, $title, $code, $description);
        
        if ($result) {
            return ['success' => true, 'message' => 'Subject updated successfully'];
        }
        
        return ['success' => false, 'message' => 'Failed to update subject'];
    }
    
    public function deleteSubject($id) {

        $id = (int)$id;
        
        if ($id <= 0) {
            return ['success' => false, 'message' => 'Invalid subject ID'];
        }
        
        $result = $this->subjectModel->delete($id);
        
        if ($result) {
            return ['success' => true, 'message' => 'Subject deleted successfully'];
        }
        
        return ['success' => false, 'message' => 'Failed to delete subject'];
    }
    
    public function enrollStudent($studentId, $subjectId) {
        $studentId = (int)$studentId;
        $subjectId = (int)$subjectId;
        
        if ($studentId <= 0 || $subjectId <= 0) {
            return ['success' => false, 'message' => 'Invalid student or subject ID'];
        }
        
        $result = $this->enrollmentModel->enrollStudent($studentId, $subjectId);
        
        if ($result) {
            return ['success' => true, 'message' => 'Enrolled successfully'];
        }
        
        return ['success' => false, 'message' => 'Already enrolled or enrollment failed'];
    }
    
    public function searchSubjects($keyword) {
        $keyword = $this->sanitize($keyword);
        
        if (empty($keyword)) {
            return [];
        }
        $subjects = $this->subjectModel->searchSubjects($keyword);
        return $subjects;
    }
}