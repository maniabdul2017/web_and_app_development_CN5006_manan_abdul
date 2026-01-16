<?php

class Enrollment extends BaseModel {
    protected $table = 'enrollments';
    
    public function enrollStudent($studentId, $subjectId) {
        if ($this->isEnrolled($studentId, $subjectId)) {
            return false;
        }
        return $this->create([
            'student_id' => (int)$studentId,
            'subject_id' => (int)$subjectId,
            'status' => 'active'
        ]);
    }
    
    public function isEnrolled($studentId, $subjectId) {
        return $this->findOneWhere([
            'student_id' => $studentId,
            'subject_id' => $subjectId
        ]) !== false;
    }
    
    public function getEnrollmentsByStudent($studentId, $status = null) {
        $sql = "SELECT e.*, s.title, s.code, s.description, u.username as professor_name
                FROM {$this->table} e
                INNER JOIN subjects s ON e.subject_id = s.id
                LEFT JOIN users u ON s.professor_id = u.id
                WHERE e.student_id = :student_id";
        $params = ['student_id' => $studentId];
        if ($status) {
            $sql .= " AND e.status = :status";
            $params['status'] = $status;
        }
        $sql .= " ORDER BY e.enrollment_date DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    public function getEnrollmentsBySubject($subjectId, $status = null) {
        $sql = "SELECT e.*, u.username, u.email
                FROM {$this->table} e
                INNER JOIN users u ON e.student_id = u.id
                WHERE e.subject_id = :subject_id";
        $params = ['subject_id' => $subjectId];
        if ($status) {
            $sql .= " AND e.status = :status";
            $params['status'] = $status;
        }
        $sql .= " ORDER BY u.username ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    public function updateStatus($enrollmentId, $status) {
        return $this->update($enrollmentId, ['status' => $status]);
    }
    
    public function updateFinalGrade($enrollmentId, $grade) {
        return $this->update($enrollmentId, [
            'final_grade' => (float)$grade,
            'status' => 'completed'
        ]);
    }
    
    public function getEnrollmentDetails($enrollmentId) {
        $sql = "SELECT e.*, s.title as subject_title, s.code as subject_code,
                u1.username as student_name, u1.email as student_email,
                u2.username as professor_name
                FROM {$this->table} e
                INNER JOIN subjects s ON e.subject_id = s.id
                INNER JOIN users u1 ON e.student_id = u1.id
                LEFT JOIN users u2 ON s.professor_id = u2.id
                WHERE e.id = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $enrollmentId]);
        return $stmt->fetch();
    }
    
}