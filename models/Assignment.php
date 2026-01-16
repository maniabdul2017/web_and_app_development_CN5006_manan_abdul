<?php


class Assignment extends BaseModel {
    protected $table = 'assignments';

    public function createAssignment($subjectId, $topicId, $title, $description, $dueDate) {
        return $this->create([
            'subject_id' => (int)$subjectId,
            'topic_id' => $topicId ? (int)$topicId : null,
            'title' => $title,
            'description' => $description,
            'due_date' => $dueDate
        ]);
    }

    public function updateAssignment($id, $subjectId, $topicId, $title, $description, $dueDate) {
        return $this->update($id, [
            'subject_id' => (int)$subjectId,
            'topic_id' => $topicId ? (int)$topicId : null,
            'title' => $title,
            'description' => $description,
            'due_date' => $dueDate
        ]);
    }
    
    public function getAssignmentsBySubject($subjectId) {
        $sql = "SELECT a.*, t.title as topic_title,
                COUNT(DISTINCT sub.id) as submission_count,
                COUNT(DISTINCT CASE WHEN sub.grade IS NOT NULL THEN sub.id END) as graded_count
                FROM {$this->table} a
                LEFT JOIN topics t ON a.topic_id = t.id
                LEFT JOIN submissions sub ON a.id = sub.assignment_id
                WHERE a.subject_id = ?
                GROUP BY a.id
                ORDER BY a.due_date DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([(int)$subjectId]);
        return $stmt->fetchAll();
    }
    
   
    public function getAssignmentsForStudent($studentId) {
        $sql = "SELECT a.*, s.title as subject_title, s.code as subject_code, t.title as topic_title,
                e.status as enrollment_status,
                sub.id as submission_id, sub.submitted_at, sub.grade, sub.feedback,
                CASE 
                    WHEN sub.id IS NOT NULL THEN 'submitted'
                    WHEN a.due_date < NOW() THEN 'overdue'
                    ELSE 'pending'
                END as status
                FROM {$this->table} a
                INNER JOIN subjects s ON a.subject_id = s.id
                INNER JOIN enrollments e ON s.id = e.subject_id
                LEFT JOIN topics t ON a.topic_id = t.id
                LEFT JOIN submissions sub ON a.id = sub.assignment_id AND sub.student_id = ?
                WHERE e.student_id = ?
                ORDER BY a.due_date DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([(int)$studentId, (int)$studentId]);
        return $stmt->fetchAll();
    }
    
    public function getAssignmentDetails($assignmentId) {
        $sql = "SELECT a.*, s.title as subject_title, s.code as subject_code,
                t.title as topic_title, t.description as topic_description
                FROM {$this->table} a
                INNER JOIN subjects s ON a.subject_id = s.id
                LEFT JOIN topics t ON a.topic_id = t.id
                WHERE a.id = ? LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([(int)$assignmentId]);
        return $stmt->fetch();
    }
    
    
    public function getPendingAssignmentsForStudent($studentId) {
        $sql = "SELECT a.*, s.title as subject_title
                FROM {$this->table} a
                INNER JOIN subjects s ON a.subject_id = s.id
                INNER JOIN enrollments e ON s.id = e.subject_id
                LEFT JOIN submissions sub ON a.id = sub.assignment_id AND sub.student_id = ?
                WHERE e.student_id = ?
                AND e.status = 'active'
                AND sub.id IS NULL
                AND a.due_date > NOW()
                ORDER BY a.due_date ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([(int)$studentId, (int)$studentId]);
        return $stmt->fetchAll();
    }
    
    public function getGeneralAssignments($subjectId) {
        $sql = "SELECT a.*, 
                COUNT(DISTINCT sub.id) as submission_count,
                COUNT(DISTINCT CASE WHEN sub.grade IS NOT NULL THEN sub.id END) as graded_count
                FROM {$this->table} a
                LEFT JOIN submissions sub ON a.id = sub.assignment_id
                WHERE a.subject_id = ? AND a.topic_id IS NULL
                GROUP BY a.id
                ORDER BY a.due_date DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([(int)$subjectId]);
        return $stmt->fetchAll();
    }
}