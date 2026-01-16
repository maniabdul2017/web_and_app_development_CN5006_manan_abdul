<?php

class SubmissionController extends BaseController {
    private $submissionModel;
    
    public function __construct() {
        $this->submissionModel = new Submission();
    }
    
    public function submitAssignment($assignmentId, $studentId, $submissionText, $hasFile = false) {
        
        $assignmentId = (int)$assignmentId;
        $studentId = (int)$studentId;
        $submissionText = $this->sanitize($submissionText);
        $hasFile = (bool)$hasFile;
        
        
        if (empty(trim($submissionText))) {
            return ['success' => false, 'message' => 'Submission text is required'];
        }
        
        if ($assignmentId <= 0) {
            return ['success' => false, 'message' => 'Invalid assignment ID'];
        }
        
        if ($studentId <= 0) {
            return ['success' => false, 'message' => 'Invalid student ID'];
        }
        
        
        $submissionId = $this->submissionModel->submitAssignment($assignmentId, $studentId, $submissionText, $hasFile);
        
        if ($submissionId) {
            return [
                'success' => true, 
                'message' => 'Assignment submitted successfully', 
                'submission_id' => $submissionId
            ];
        }
        
        return ['success' => false, 'message' => 'Failed to submit assignment'];
    }
    
    public function getAssignmentSubmissions($assignmentId) {
        $assignmentId = (int)$assignmentId;
        
        if ($assignmentId <= 0) {
            return [];
        }
        
        $submissions = $this->submissionModel->getSubmissionsByAssignment($assignmentId);
        return $submissions;
    }
    
    public function getStudentSubmissions($studentId) {
    
        $studentId = (int)$studentId;
        
        if ($studentId <= 0) {
            return [];
        }
        
        $submissions = $this->submissionModel->getSubmissionsByStudent($studentId);
        return $submissions;
    }
    
    public function getGradedSubmissions($studentId) {
        
        $studentId = (int)$studentId;
        
        if ($studentId <= 0) {
            return [];
        }
        
        $submissions = $this->submissionModel->getGradedSubmissionsByStudent($studentId);
        return $submissions;
    }
    
    public function getSubmission($id) {
        
        $id = (int)$id;
        
        if ($id <= 0) {
            return null;
        }
        
        $submission = $this->submissionModel->getSubmissionDetails($id);
        return $submission;
    }
    
    public function gradeSubmission($submissionId, $grade, $feedback = null) {
        
        $submissionId = (int)$submissionId;
        $grade = (float)$grade;
        $feedback = $feedback ? $this->sanitize($feedback) : null;
        
        
        if ($submissionId <= 0) {
            return ['success' => false, 'message' => 'Invalid submission ID'];
        }
        
        
        if ($grade < 0 || $grade > 10) {
            return [
                'success' => false, 
                'message' => "Grade must be between 0 and 10 (received: {$grade})"
            ];
        }
        
        
        $submission = $this->submissionModel->findById($submissionId);
        if (!$submission) {
            return ['success' => false, 'message' => 'Submission not found'];
        }
        
        try {
        
            $result = $this->submissionModel->gradeSubmission($submissionId, $grade, $feedback);
            
            if ($result) {
                return [
                    'success' => true, 
                    'message' => 'Submission graded successfully',
                    'grade' => $grade
                ];
            }
            
            return ['success' => false, 'message' => 'Failed to save grade to database'];
            
        } catch (Exception $e) {
            error_log("Grade submission error: " . $e->getMessage());
            return [
                'success' => false, 
                'message' => 'Database error: ' . $e->getMessage()
            ];
        }
    }
    
    public function getUngradedSubmissions($subjectId = null) {
        
        $subjectId = $subjectId ? (int)$subjectId : null;
        
        if ($subjectId !== null && $subjectId <= 0) {
            return [];
        }
        
        $submissions = $this->submissionModel->getUngradedSubmissions($subjectId);
        return $submissions;
    }
    
    public function getStudentStatistics($studentId) {
        
        $studentId = (int)$studentId;
        
        if ($studentId <= 0) {
            return [
                'average_grade' => null,
                'total_submissions' => 0,
                'graded_submissions' => 0,
                'pending_grade' => 0
            ];
        }
        
        $average = $this->submissionModel->getStudentAverageGrade($studentId);
        $submissions = $this->submissionModel->getSubmissionsByStudent($studentId);
        $graded = $this->submissionModel->getGradedSubmissionsByStudent($studentId);
        
        return [
            'average_grade' => $average,
            'total_submissions' => count($submissions),
            'graded_submissions' => count($graded),
            'pending_grade' => count($submissions) - count($graded)
        ];
    }
    
    public function getGradedSubmissionsForProfessor($subjectId = null) {
        
        $subjectId = $subjectId ? (int)$subjectId : null;
        
        if ($subjectId !== null && $subjectId <= 0) {
            return [];
        }
        
        $submissions = $this->submissionModel->getGradedSubmissions($subjectId);
        return $submissions;
    }


    public function getAllSubmissions($subjectId = null) {
        
        $subjectId = $subjectId ? (int)$subjectId : null;
        
        if ($subjectId !== null && $subjectId <= 0) {
            return [];
        }
        
        $submissions = $this->submissionModel->getAllSubmissionsForProfessor($subjectId);
        return $submissions;
    }
}