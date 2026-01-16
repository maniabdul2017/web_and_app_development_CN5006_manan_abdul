<?php


class Topic extends BaseModel {
    protected $table = 'topics';
    

    public function createTopic($subjectId, $title, $description = null, $orderNum = 0, $content = null) {
        return $this->create([
            'subject_id' => (int)$subjectId,
            'title' => $title,
            'description' => $description,
            'order_num' => (int)$orderNum,
            'content' => $content 
        ]);
    }

    public function updateTopic($id, $title, $description = null, $orderNum = null, $content = null) {
        $data = [
            'title' => $title,
            'description' => $description
        ];
        
        if ($orderNum !== null) {
            $data['order_num'] = (int)$orderNum;
        }
        
        if ($content !== null) {
            $data['content'] = $content; 
        }
        
        return $this->update($id, $data);
    }
    
    
    public function getNextOrderNum($subjectId) {
        $sql = "SELECT COALESCE(MAX(order_num), 0) + 1 as next_order FROM {$this->table} WHERE subject_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([(int)$subjectId]);
        return (int)$stmt->fetch()['next_order'];
    }
    
    
    public function getTopicsBySubject($subjectId) {
        $sql = "SELECT t.*, 
                COUNT(DISTINCT a.id) as assignment_count
                FROM {$this->table} t
                LEFT JOIN assignments a ON t.id = a.topic_id
                WHERE t.subject_id = ?
                GROUP BY t.id
                ORDER BY t.order_num ASC, t.created_at ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([(int)$subjectId]);
        return $stmt->fetchAll();
    }
    
    
    public function getTopicWithSubject($topicId) {
        $sql = "SELECT t.*, s.title as subject_title, s.code as subject_code, s.professor_id
                FROM {$this->table} t
                INNER JOIN subjects s ON t.subject_id = s.id
                WHERE t.id = ? LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([(int)$topicId]);
        return $stmt->fetch();
    }
    
    
    public function getTopicAssignments($topicId) {
        $sql = "SELECT a.*, 
                COUNT(DISTINCT sub.id) as submission_count,
                COUNT(DISTINCT CASE WHEN sub.grade IS NOT NULL THEN sub.id END) as graded_count
                FROM assignments a
                LEFT JOIN submissions sub ON a.id = sub.assignment_id
                WHERE a.topic_id = ?
                GROUP BY a.id
                ORDER BY a.due_date DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([(int)$topicId]);
        return $stmt->fetchAll();
    }
    
    
    public function reorderTopics($subjectId, $topicOrders) {
        foreach ($topicOrders as $topicId => $orderNum) {
            $sql = "UPDATE {$this->table} SET order_num = ? WHERE id = ? AND subject_id = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                (int)$orderNum,
                (int)$topicId,
                (int)$subjectId
            ]);
        }
        return true;
    }
}