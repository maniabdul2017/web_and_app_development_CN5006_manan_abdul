<?php


class Student {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    
    public function getDashboardStats($studentId) {
        $studentId = (int)$studentId;
        
        
        $stmt = $this->db->prepare("
            SELECT COUNT(*) as count 
            FROM enrollments 
            WHERE student_id = ? AND status = 'active'
        ");
        $stmt->execute([$studentId]);
        $enrolledCount = $stmt->fetch()['count'];
        
        
        $stmt = $this->db->prepare("
            SELECT COUNT(DISTINCT a.id) as count
            FROM assignments a
            INNER JOIN enrollments e ON e.subject_id = a.subject_id
            WHERE e.student_id = ? AND e.status = 'active'
        ");
        $stmt->execute([$studentId]);
        $totalAssignments = $stmt->fetch()['count'];
        
        $stmt = $this->db->prepare("
            SELECT COUNT(DISTINCT a.id) as count
            FROM assignments a
            INNER JOIN enrollments e ON e.subject_id = a.subject_id
            LEFT JOIN submissions s ON s.assignment_id = a.id AND s.student_id = ?
            WHERE e.student_id = ? 
                AND e.status = 'active'
                AND s.id IS NULL
                AND a.due_date > NOW()
        ");
        $stmt->execute([$studentId, $studentId]);
        $pendingCount = $stmt->fetch()['count'];
        
        $stmt = $this->db->prepare("
            SELECT AVG(grade) as avg_grade
            FROM submissions
            WHERE student_id = ? AND grade IS NOT NULL
        ");
        $stmt->execute([$studentId]);
        $avgGrade = $stmt->fetch()['avg_grade'];
        
        return [
            'enrolled_subjects' => $enrolledCount,
            'total_assignments' => $totalAssignments,
            'pending_assignments' => $pendingCount,
            'average_grade' => $avgGrade ? round($avgGrade, 2) : null
        ];
    }

    public function updateSubjectFinalGrade($studentId, $subjectId) {
        $studentId = (int)$studentId;
        $subjectId = (int)$subjectId;
        
        
        $stmt = $this->db->prepare("
            SELECT AVG(s.grade) as avg_grade
            FROM submissions s
            INNER JOIN assignments a ON a.id = s.assignment_id
            WHERE s.student_id = ? 
                AND a.subject_id = ?
                AND s.grade IS NOT NULL
        ");
        $stmt->execute([$studentId, $subjectId]);
        $result = $stmt->fetch();
        
        $finalGrade = $result['avg_grade'] ? round($result['avg_grade'], 2) : null;
        
        
        $stmt = $this->db->prepare("
            UPDATE enrollments 
            SET final_grade = ?
            WHERE student_id = ? AND subject_id = ?
        ");
        $stmt->execute([$finalGrade, $studentId, $subjectId]);
        
        return $finalGrade;
    }
}