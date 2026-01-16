<?php


class Subject extends BaseModel {
    protected $table = 'subjects';
    
    public function getAllSubjects() {
        return $this->findAll('title ASC');
    }
    
    public function getSubjectsByProfessor($professorId) {
        return $this->findWhere(['professor_id' => (int)$professorId], 'title ASC');
    }
    
    public function getSubjectWithProfessor($subjectId) {
        $sql = "SELECT s.*, u.username as professor_name, u.email as professor_email
                FROM {$this->table} s
                LEFT JOIN users u ON s.professor_id = u.id
                WHERE s.id = ? LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([(int)$subjectId]);
        return $stmt->fetch();
    }

    public function createSubject($title, $code, $description, $professorId) {
        return $this->create([
            'title' => $title,
            'code' => $code,
            'description' => $description,
            'professor_id' => (int)$professorId
        ]);
    }

    public function updateSubject($id, $title, $code, $description) {
        return $this->update($id, [
            'title' => $title,
            'code' => $code,
            'description' => $description
        ]);
    }
    
    public function codeExists($code, $excludeId = null) {
        if ($excludeId) {
            $sql = "SELECT id FROM {$this->table} WHERE code = ? AND id != ? LIMIT 1";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$code, (int)$excludeId]);
        } else {
            $sql = "SELECT id FROM {$this->table} WHERE code = ? LIMIT 1";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$code]);
        }
        return $stmt->fetch() !== false;
    }
    
    public function getSubjectsForStudent($studentId) {
        $sql = "SELECT s.*, e.enrollment_date, e.status, e.final_grade, u.username as professor_name
                FROM {$this->table} s
                INNER JOIN enrollments e ON s.id = e.subject_id
                LEFT JOIN users u ON s.professor_id = u.id
                WHERE e.student_id = ?
                ORDER BY s.title ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([(int)$studentId]);
        return $stmt->fetchAll();
    }
    
    public function getEnrolledStudentsCount($subjectId) {
        $sql = "SELECT COUNT(*) as total FROM enrollments 
                WHERE subject_id = ? AND status = 'active'";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([(int)$subjectId]);
        $result = $stmt->fetch();
        return (int)$result['total'];
    }
    
    public function searchSubjects($keyword) {
        $sql = "SELECT s.*, u.username as professor_name
                FROM {$this->table} s
                LEFT JOIN users u ON s.professor_id = u.id
                WHERE s.title LIKE ? OR s.code LIKE ? OR s.description LIKE ?
                ORDER BY s.title ASC";
        $stmt = $this->db->prepare($sql);
        $searchTerm = "%{$keyword}%";
        $stmt->execute([$searchTerm, $searchTerm, $searchTerm]);
        return $stmt->fetchAll();
    }
}