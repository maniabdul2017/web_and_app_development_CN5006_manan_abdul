<?php


class Submission extends BaseModel {
    protected $table = 'submissions';
    
    public function submitAssignment($assignmentId, $studentId, $submissionText, $hasFile = false) {
        $existing = $this->findOneWhere([
            'assignment_id' => (int)$assignmentId,
            'student_id' => (int)$studentId
        ]);
        
        if ($existing) {
            return $this->update($existing['id'], [
                'submission_text' => $submissionText,
                'file_uploaded' => $hasFile ? 1 : 0
            ]);
        }
        
        return $this->create([
            'assignment_id' => (int)$assignmentId,
            'student_id' => (int)$studentId,
            'submission_text' => $submissionText,
            'file_uploaded' => $hasFile ? 1 : 0
        ]);
    }

    public function gradeSubmission($submissionId, $grade, $feedback = null) {

        $result = $this->update($submissionId, [
            'grade' => (float)$grade,
            'feedback' => $feedback,
            'graded_at' => date('Y-m-d H:i:s')
        ]);
    
        if ($result) {
            $submission = $this->findById($submissionId);
            if ($submission) {
                $assignmentModel = new Assignment();
                $assignment = $assignmentModel->findById($submission['assignment_id']);
                
                if ($assignment) {
                    
                    $studentController = new StudentsController();
                    $studentController->recalculateFinalGrade(
                        $submission['student_id'], 
                        $assignment['subject_id']
                    );
                }
            }
        }
        
        return $result;
    }
    
    public function getSubmission($assignmentId, $studentId) {
        return $this->findOneWhere([
            'assignment_id' => (int)$assignmentId,
            'student_id' => (int)$studentId
        ]);
    }
    
    public function getSubmissionsByAssignment($assignmentId) {
        $sql = "SELECT s.*, u.username, u.email, a.title as assignment_title, a.due_date
                FROM {$this->table} s
                INNER JOIN users u ON s.student_id = u.id
                INNER JOIN assignments a ON s.assignment_id = a.id
                WHERE s.assignment_id = ?
                ORDER BY s.submitted_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([(int)$assignmentId]);
        return $stmt->fetchAll();
    }
    
    public function getSubmissionsByStudent($studentId) {
        $sql = "SELECT s.*, a.title as assignment_title, a.due_date,
                sub.title as subject_title, sub.code as subject_code, sub.id as subject_id
                FROM {$this->table} s
                INNER JOIN assignments a ON s.assignment_id = a.id
                INNER JOIN subjects sub ON a.subject_id = sub.id
                WHERE s.student_id = ?
                ORDER BY s.submitted_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([(int)$studentId]);
        return $stmt->fetchAll();
    }
    
    public function getGradedSubmissionsByStudent($studentId) {
        $sql = "SELECT s.*, a.title as assignment_title,
                sub.title as subject_title, sub.code as subject_code
                FROM {$this->table} s
                INNER JOIN assignments a ON s.assignment_id = a.id
                INNER JOIN subjects sub ON a.subject_id = sub.id
                WHERE s.student_id = ? AND s.grade IS NOT NULL
                ORDER BY s.graded_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([(int)$studentId]);
        return $stmt->fetchAll();
    }
    
    public function getUngradedSubmissions($subjectId = null) {
        $sql = "SELECT s.*, u.username, u.email, a.title as assignment_title, a.due_date,
                sub.title as subject_title, sub.code as subject_code, sub.id as subject_id
                FROM {$this->table} s
                INNER JOIN users u ON s.student_id = u.id
                INNER JOIN assignments a ON s.assignment_id = a.id
                INNER JOIN subjects sub ON a.subject_id = sub.id
                WHERE s.grade IS NULL";
        $params = [];
        if ($subjectId) {
            $sql .= " AND sub.id = ?";
            $params[] = (int)$subjectId;
        }
        $sql .= " ORDER BY s.submitted_at ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    public function getSubmissionDetails($submissionId) {
        $sql = "SELECT s.*, u.username as student_name, u.email as student_email,
                a.title as assignment_title, a.description as assignment_description, a.due_date,
                sub.title as subject_title, sub.code as subject_code
                FROM {$this->table} s
                INNER JOIN users u ON s.student_id = u.id
                INNER JOIN assignments a ON s.assignment_id = a.id
                INNER JOIN subjects sub ON a.subject_id = sub.id
                WHERE s.id = ? LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([(int)$submissionId]);
        return $stmt->fetch();
    }
    

    public function getStudentAverageGrade($studentId) {
        $sql = "SELECT AVG(grade) as average FROM {$this->table}
                WHERE student_id = ? AND grade IS NOT NULL";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([(int)$studentId]);
        $result = $stmt->fetch();
        return $result['average'] ? round($result['average'], 2) : null;
    }
    

    public function getStudentSubjectAverage($studentId, $subjectId) {
        $sql = "SELECT AVG(s.grade) as average 
                FROM {$this->table} s
                INNER JOIN assignments a ON s.assignment_id = a.id
                WHERE s.student_id = ? 
                AND a.subject_id = ? 
                AND s.grade IS NOT NULL";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([(int)$studentId, (int)$subjectId]);
        $result = $stmt->fetch();
        return $result['average'] ? round($result['average'], 2) : null;
    }

    public function getGradedSubmissions($subjectId = null) {
        $sql = "SELECT s.*, u.username, u.email, 
                a.title as assignment_title, a.due_date,
                sub.title as subject_title, sub.code as subject_code, sub.id as subject_id
                FROM {$this->table} s
                INNER JOIN users u ON s.student_id = u.id
                INNER JOIN assignments a ON s.assignment_id = a.id
                INNER JOIN subjects sub ON a.subject_id = sub.id
                WHERE s.grade IS NOT NULL";
        $params = [];
        if ($subjectId) {
            $sql .= " AND sub.id = ?";
            $params[] = (int)$subjectId;
        }
        $sql .= " ORDER BY s.graded_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

 
    public function getAllSubmissionsForProfessor($subjectId = null) {
        $sql = "SELECT s.*, u.username, u.email,
                a.title as assignment_title, a.due_date,
                sub.title as subject_title, sub.code as subject_code, sub.id as subject_id,
                CASE WHEN s.grade IS NOT NULL THEN 'graded' ELSE 'pending' END as status
                FROM {$this->table} s
                INNER JOIN users u ON s.student_id = u.id
                INNER JOIN assignments a ON s.assignment_id = a.id
                INNER JOIN subjects sub ON a.subject_id = sub.id
                WHERE 1=1";
        $params = [];
        if ($subjectId) {
            $sql .= " AND sub.id = ?";
            $params[] = (int)$subjectId;
        }
        $sql .= " ORDER BY s.submitted_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}