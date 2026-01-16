<?php

class StudentsController extends BaseController {
    private $userModel;
    private $subjectModel;
    private $enrollmentModel;

    
    public function __construct() {
        $this->userModel = new User();
        $this->subjectModel = new Subject();
        $this->enrollmentModel = new Enrollment();
    }
    
    
    public function recalculateFinalGrade($studentId, $subjectId) {
        
        $studentId = (int)$studentId;
        $subjectId = (int)$subjectId;
        
        
        if ($studentId <= 0 || $subjectId <= 0) {
            return ['success' => false, 'message' => 'Invalid student or subject ID'];
        }
        
        $db = Database::getInstance()->getConnection();
        
        $stmt = $db->prepare("
            SELECT AVG(sub.grade) as average_grade
            FROM submissions sub
            INNER JOIN assignments a ON a.id = sub.assignment_id
            WHERE sub.student_id = ?
                AND a.subject_id = ?
                AND sub.grade IS NOT NULL
        ");
        $stmt->execute([$studentId, $subjectId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $averageGrade = $result['average_grade'] ? round($result['average_grade'], 2) : null;
        if ($averageGrade !== null) {
            $stmt = $db->prepare("
                UPDATE enrollments 
                SET final_grade = ?
                WHERE student_id = ? AND subject_id = ?
            ");
            $stmt->execute([$averageGrade, $studentId, $subjectId]);
            
            return ['success' => true, 'final_grade' => $averageGrade];
        }
        
        return ['success' => false, 'message' => 'No graded assignments found'];
    }
    
    
    public function getProfessorStudents($professorId, $subjectId = null) {
        
        $professorId = (int)$professorId;
        $subjectId = $subjectId ? (int)$subjectId : null;        
        if ($professorId <= 0) {
            return [];
        }

        if ($subjectId !== null && $subjectId <= 0) {
            return [];
        }
        
        $db = Database::getInstance()->getConnection();
        
        $sql = "
            SELECT DISTINCT
                u.id as student_id,
                u.username,
                u.email,
                COUNT(DISTINCT e.subject_id) as enrolled_subjects,
                COUNT(DISTINCT s.id) as total_submissions,
                AVG(s.grade) as average_grade
            FROM users u
            INNER JOIN enrollments e ON e.student_id = u.id
            INNER JOIN subjects sub ON sub.id = e.subject_id
            LEFT JOIN assignments a ON a.subject_id = sub.id
            LEFT JOIN submissions s ON s.student_id = u.id AND s.assignment_id = a.id
            WHERE sub.professor_id = ?
                AND u.role_id = ?
        ";
        
        $params = [$professorId, ROLE_STUDENT];
        
        if ($subjectId) {
            $sql .= " AND sub.id = ?";
            $params[] = $subjectId;
        }
        
        $sql .= " GROUP BY u.id, u.username, u.email ORDER BY u.username ASC";
        
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    
     
    public function getStudentDetails($studentId, $professorId) {
        
        $studentId = (int)$studentId;
        $professorId = (int)$professorId;
        
        
        if ($studentId <= 0 || $professorId <= 0) {
            return null;
        }
        
        $db = Database::getInstance()->getConnection();
        
        
        $student = $this->userModel->findById($studentId);
        if (!$student || $student['role_id'] != ROLE_STUDENT) {
            return null;
        }
        
      
      
        $stmt = $db->prepare("
            SELECT 
                e.id as enrollment_id,
                e.enrollment_date,
                e.status,
                e.final_grade,
                s.id as subject_id,
                s.title as subject_title,
                s.code as subject_code,
                COUNT(DISTINCT a.id) as total_assignments,
                COUNT(DISTINCT sub.id) as submitted_assignments,
                SUM(CASE WHEN sub.grade IS NOT NULL THEN 1 ELSE 0 END) as graded_assignments,
                AVG(sub.grade) as calculated_average
            FROM enrollments e
            INNER JOIN subjects s ON s.id = e.subject_id
            LEFT JOIN assignments a ON a.subject_id = s.id
            LEFT JOIN submissions sub ON sub.assignment_id = a.id AND sub.student_id = e.student_id
            WHERE e.student_id = ?
                AND s.professor_id = ?
            GROUP BY e.id, e.enrollment_date, e.status, e.final_grade, s.id, s.title, s.code
            ORDER BY e.status ASC, s.code ASC
        ");
        $stmt->execute([$studentId, $professorId]);
        $enrollments = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
       
       
        $stmt = $db->prepare("
            SELECT 
                sub.id,
                sub.submitted_at,
                sub.grade,
                sub.feedback,
                a.title as assignment_title,
                s.title as subject_title,
                s.code as subject_code
            FROM submissions sub
            INNER JOIN assignments a ON a.id = sub.assignment_id
            INNER JOIN subjects s ON s.id = a.subject_id
            WHERE sub.student_id = ?
                AND s.professor_id = ?
            ORDER BY sub.submitted_at DESC
            LIMIT 10
        ");
        $stmt->execute([$studentId, $professorId]);
        $recentSubmissions = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        return [
            'student' => [
                'id' => $student['id'],
                'username' => $student['username'],
                'email' => $student['email'],
                'created_at' => $student['created_at']
            ],
            'enrollments' => $enrollments,
            'recent_submissions' => $recentSubmissions
        ];
    }
    
 
    public function getSubjectStudents($subjectId, $professorId) {
        $subjectId = (int)$subjectId;
        $professorId = (int)$professorId;
        
        
        if ($subjectId <= 0 || $professorId <= 0) {
            return [];
        }
        
        
        $subject = $this->subjectModel->findById($subjectId);
        if (!$subject || $subject['professor_id'] != $professorId) {
            return [];
        }
        
        $db = Database::getInstance()->getConnection();
        
        $stmt = $db->prepare("
            SELECT 
                u.id as student_id,
                u.username,
                u.email,
                e.id as enrollment_id,
                e.enrollment_date,
                e.status,
                e.final_grade,
                COUNT(DISTINCT a.id) as total_assignments,
                COUNT(DISTINCT s.id) as submitted_assignments,
                SUM(CASE WHEN s.grade IS NOT NULL THEN 1 ELSE 0 END) as graded_assignments,
                AVG(s.grade) as calculated_average
            FROM enrollments e
            INNER JOIN users u ON u.id = e.student_id
            LEFT JOIN assignments a ON a.subject_id = e.subject_id
            LEFT JOIN submissions s ON s.assignment_id = a.id AND s.student_id = e.student_id
            WHERE e.subject_id = ?
            GROUP BY u.id, u.username, u.email, e.id, e.enrollment_date, e.status, e.final_grade
            ORDER BY e.status ASC, u.username ASC
        ");
        $stmt->execute([$subjectId]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateFinalGrade($enrollmentId, $finalGrade, $markCompleted = false) {
        $enrollmentId = (int)$enrollmentId;
        $finalGrade = (float)$finalGrade;
        $markCompleted = (bool)$markCompleted;
    
        if ($enrollmentId <= 0) {
            return ['success' => false, 'message' => 'Invalid enrollment ID'];
        }
        
        if ($finalGrade < 0 || $finalGrade > 10) {
            return ['success' => false, 'message' => 'Grade must be between 0 and 10'];
        }
        
        $enrollment = $this->enrollmentModel->findById($enrollmentId);
        if (!$enrollment) {
            return ['success' => false, 'message' => 'Enrollment not found'];
        }
        
        $data = ['final_grade' => $finalGrade];
        
        if ($markCompleted) {
            $data['status'] = 'completed';
        }
        
        
        $result = $this->enrollmentModel->update($enrollmentId, $data);
        
        if ($result) {
            return ['success' => true, 'message' => 'Grade updated successfully (manual override)'];
        }
        
        return ['success' => false, 'message' => 'Failed to update grade'];
    }

}