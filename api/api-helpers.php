<?php

function jsonSuccess($data = []) {
    header('Content-Type: application/json');
    echo json_encode(array_merge(['success' => true], $data));
    exit;
}


function jsonError($message, $statusCode = 400) {
    http_response_code($statusCode);
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => $message]);
    exit;
}


function verifySubjectOwnership($subjectId, $professorId) {
    $subjectModel = new Subject();
    $subject = $subjectModel->findById($subjectId);
    
    if (!$subject) {
        jsonError('Subject not found', 404);
    }
    
    if ($subject['professor_id'] != $professorId) {
        jsonError('Unauthorized', 403);
    }
    
    return $subject;
}

function verifyTopicOwnership($topicId, $subjectId) {
    $topicModel = new Topic();
    $topic = $topicModel->findById($topicId);
    
    if (!$topic) {
        jsonError('Topic not found', 404);
    }
    
    if ($topic['subject_id'] != $subjectId) {
        jsonError('Topic does not belong to this subject', 400);
    }
    
    return $topic;
}


function verifyEnrollmentOwnership($enrollmentId, $professorId) {
    $enrollmentModel = new Enrollment();
    $enrollment = $enrollmentModel->findById($enrollmentId);
    
    if (!$enrollment) {
        jsonError('Enrollment not found', 404);
    }
    
    $subjectModel = new Subject();
    $subject = $subjectModel->findById($enrollment['subject_id']);
    
    if (!$subject || $subject['professor_id'] != $professorId) {
        jsonError('Unauthorized', 403);
    }
    
    return $enrollment;
}


function verifyAssignmentOwnership($assignmentId, $professorId) {
    $assignmentModel = new Assignment();
    $assignment = $assignmentModel->findById($assignmentId);
    
    if (!$assignment) {
        jsonError('Assignment not found', 404);
    }
    
    $subjectModel = new Subject();
    $subject = $subjectModel->findById($assignment['subject_id']);
    
    if (!$subject || $subject['professor_id'] != $professorId) {
        jsonError('Unauthorized', 403);
    }
    
    return $assignment;
}


function handleApiError($e) {
    error_log("API Error: " . $e->getMessage());
    jsonError('An error occurred: ' . $e->getMessage(), 500);
}


function validateGrade($grade) {
    $grade = floatval($grade);
    
    if ($grade < 0 || $grade > 10) {
        jsonError('Grade must be between 0 and 10', 400);
    }
    
    return $grade;
}


function getParam($key, $method = 'POST', $default = null) {
    $source = $method === 'POST' ? $_POST : $_GET;
    return $source[$key] ?? $default;
}

function requireParam($key, $method = 'POST') {
    $value = getParam($key, $method);
    
    if ($value === null || $value === '') {
        jsonError(ucfirst($key) . ' is required', 400);
    }
    
    return $value;
}