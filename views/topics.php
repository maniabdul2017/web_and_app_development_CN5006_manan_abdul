<?php
require_once __DIR__ . '/../init.php';
requireLogin();

$subjectId = $_GET['subject'] ?? 0;

if (!$subjectId) {
    header('Location: ' . BASE_URL . '/views/subjects.php');
    exit;
}

$subjectModel = new Subject();
$subject = $subjectModel->findById($subjectId);

if (!$subject) {
    header('Location: ' . BASE_URL . '/views/subjects.php');
    exit;
}


if (hasRole(ROLE_PROFESSOR) && $subject['professor_id'] != $_SESSION['user_id']) {
    header('Location: ' . BASE_URL . '/views/subjects.php');
    exit;
}

if (hasRole(ROLE_STUDENT)) {
    $enrollmentModel = new Enrollment();
    $enrollment = $enrollmentModel->findOneWhere([
        'student_id' => $_SESSION['user_id'],
        'subject_id' => $subjectId
    ]);
    
    if (!$enrollment || ($enrollment['status'] != 'active' && $enrollment['status'] != 'completed')) {
        header('Location: ' . BASE_URL . '/views/subjects.php');
        exit;
    }
}

$pageTitle = $subject['title'] . ' - Topics & Assignments';
$additionalJS = 'topics.js';
$additionalCSS = 'topics.css';

include __DIR__ . '/layouts/header.php';
include __DIR__ . '/layouts/nav.php';
?>

<div class="dashboard-container">
    <div class="container">
        <div style="margin-bottom:2rem;">
            <a href="<?php echo BASE_URL; ?>/views/<?php echo hasRole(ROLE_PROFESSOR) ? 'dashboard.php' : 'subjects.php'; ?>" 
               class="btn btn-secondary btn-small" style="margin-bottom:1rem;">
                ← Back to <?php echo hasRole(ROLE_PROFESSOR) ? 'Dashboard' : 'Subjects'; ?>
            </a>
            
            <div class="dashboard-header">
                <h1 class="animate-fade-in">
                    <img src="<?php echo BASE_URL; ?>/pictures/books.svg" alt="subject" style="height:40px;width:40px;display:inline;vertical-align:middle;">
                    <?php echo htmlspecialchars($subject['title']); ?>
                </h1>
                <p class="dashboard-subtitle animate-fade-in-delay">
                    <strong style="color:var(--primary-color);font-size:1.1rem;"><?php echo htmlspecialchars($subject['code']); ?></strong>
                    <br>
                    <?php echo htmlspecialchars($subject['description']); ?>
                </p>
            </div>
        </div>

        <div id="alertMessage"></div>

        
        <?php if (hasRole(ROLE_PROFESSOR)): ?>
        <div class="card-3d" style="padding:1.5rem;margin-bottom:2rem;">
            <div style="display:flex;gap:1rem;flex-wrap:wrap;">
                <button class="btn btn-primary" onclick="showCreateTopicModal()">
                    Create New Topic
                </button>
                <button class="btn btn-secondary" onclick="showCreateAssignmentModal(null)">
                    Add Assignment
                </button>
            </div>
        </div>
        <?php endif; ?>


        <div class="card-3d" style="margin-bottom:2rem;">
            <div style="padding:1.5rem;border-bottom:3px solid var(--border-color);display:flex;justify-content:space-between;align-items:center;">
                <h2 style="margin:0;display:flex;align-items:center;gap:0.5rem;">
                    <img src="<?php echo BASE_URL; ?>/pictures/memo.svg" alt="general" style="height:24px;width:24px;">
                    📝 General Assignments
                </h2>
                <span id="generalCount" class="badge badge-yellow">0</span>
            </div>
            <div id="generalAssignments" style="padding:1.5rem;">
                <div style="text-align:center;padding:2rem;color:var(--text-secondary);">
                    <div style="font-size:2rem;">⏳</div>
                    <p style="margin-top:0.5rem;">Loading...</p>
                </div>
            </div>
        </div>

        
        <div class="card-3d">
            <div style="padding:1.5rem;border-bottom:3px solid var(--border-color);">
                <h2 style="margin:0;display:flex;align-items:center;gap:0.5rem;">
                    <img src="<?php echo BASE_URL; ?>/pictures/books.svg" alt="topics" style="height:24px;width:24px;">
                    📚 Course Topics
                </h2>
            </div>
            <div id="topicsList" style="padding:1.5rem;">
                <div style="text-align:center;padding:2rem;color:var(--text-secondary);">
                    <div style="font-size:2rem;">⏳</div>
                    <p style="margin-top:0.5rem;">Loading topics...</p>
                </div>
            </div>
        </div>
    </div>
</div>


<?php if (hasRole(ROLE_PROFESSOR)): ?>
<div id="createTopicModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Create New Topic</h2>
            <button class="modal-close" onclick="closeCreateTopicModal()">&times;</button>
        </div>
        <form id="createTopicForm" onsubmit="handleCreateTopic(event)">
            <div class="modal-body">
                <input type="hidden" name="subject_id" value="<?php echo $subjectId; ?>">
                <div class="form-group">
                    <label for="topicTitle" class="form-label">Topic Title *</label>
                    <input type="text" id="topicTitle" name="title" class="form-input" required>
                </div>
                <div class="form-group">
                    <label for="topicDescription" class="form-label">Description</label>
                    <textarea id="topicDescription" name="description" class="form-input" rows="3"></textarea>
                    <small style="color:var(--text-secondary);display:block;margin-top:0.25rem;">
                        Short description shown in topic card
                    </small>
                </div>
                <div class="form-group">
                    <label for="topicContent" class="form-label">Content</label>
                    <textarea id="topicContent" name="content" class="form-input" rows="10" style="font-family:monospace;"></textarea>
                    <small style="color:var(--text-secondary);display:block;margin-top:0.25rem;">
                        Full lesson content shown when topic is expanded (supports line breaks)
                    </small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeCreateTopicModal()">Cancel</button>
                <button type="submit" class="btn btn-primary" id="createTopicBtn">Create Topic</button>
            </div>
        </form>
    </div>
</div>

<div id="editTopicModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Edit Topic</h2>
            <button class="modal-close" onclick="closeEditTopicModal()">&times;</button>
        </div>
        <form id="editTopicForm" onsubmit="handleEditTopic(event)">
            <div class="modal-body">
                <input type="hidden" id="editTopicId" name="topic_id">
                <div class="form-group">
                    <label for="editTopicTitle" class="form-label">Topic Title *</label>
                    <input type="text" id="editTopicTitle" name="title" class="form-input" required>
                </div>
                <div class="form-group">
                    <label for="editTopicDescription" class="form-label">Description</label>
                    <textarea id="editTopicDescription" name="description" class="form-input" rows="3"></textarea>
                    <small style="color:var(--text-secondary);display:block;margin-top:0.25rem;">
                        Short description shown in topic card
                    </small>
                </div>
                <div class="form-group">
                    <label for="editTopicContent" class="form-label">Content</label>
                    <textarea id="editTopicContent" name="content" class="form-input" rows="10" style="font-family:monospace;"></textarea>
                    <small style="color:var(--text-secondary);display:block;margin-top:0.25rem;">
                        Full lesson content shown when topic is expanded (supports line breaks)
                    </small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeEditTopicModal()">Cancel</button>
                <button type="submit" class="btn btn-primary" id="editTopicBtn">Update Topic</button>
            </div>
        </form>
    </div>
</div>

<div id="createAssignmentModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Create Assignment</h2>
            <button class="modal-close" onclick="closeCreateAssignmentModal()">&times;</button>
        </div>
        <form id="createAssignmentForm" onsubmit="handleCreateAssignment(event)">
            <div class="modal-body">
                <input type="hidden" name="subject_id" value="<?php echo $subjectId; ?>">
                
                <div class="form-group">
                    <label for="assignmentTopicId" class="form-label">Topic (Optional)</label>
                    <select id="assignmentTopicId" name="topic_id" class="form-input">
                        <option value="">General Assignment (No Topic)</option>
                    </select>
                    <small style="color:var(--text-secondary);display:block;margin-top:0.25rem;">
                        Leave as "General" to create an assignment not attached to any topic
                    </small>
                </div>
                
                <div class="form-group">
                    <label for="assignmentTitle" class="form-label">Assignment Title *</label>
                    <input type="text" id="assignmentTitle" name="title" class="form-input" required>
                </div>
                <div class="form-group">
                    <label for="assignmentDescription" class="form-label">Description *</label>
                    <textarea id="assignmentDescription" name="description" class="form-input" rows="5" required></textarea>
                </div>
                <div class="form-group">
                    <label for="assignmentDueDate" class="form-label">Due Date *</label>
                    <input type="datetime-local" id="assignmentDueDate" name="due_date" class="form-input" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeCreateAssignmentModal()">Cancel</button>
                <button type="submit" class="btn btn-primary" id="createAssignmentBtn">Create Assignment</button>
            </div>
        </form>
    </div>
</div>

<div id="editAssignmentModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Edit Assignment</h2>
            <button class="modal-close" onclick="closeEditAssignmentModal()">&times;</button>
        </div>
        <form id="editAssignmentForm" onsubmit="handleEditAssignment(event)">
            <div class="modal-body">
                <input type="hidden" id="editAssignmentId" name="assignment_id">
                
                <div class="form-group">
                    <label for="editAssignmentTopicId" class="form-label">Topic (Optional)</label>
                    <select id="editAssignmentTopicId" name="topic_id" class="form-input">
                        <option value="">General Assignment (No Topic)</option>
                    </select>
                    <small style="color:var(--text-secondary);display:block;margin-top:0.25rem;">
                        You can move this assignment to a different topic or make it general
                    </small>
                </div>
                
                <div class="form-group">
                    <label for="editAssignmentTitle" class="form-label">Assignment Title *</label>
                    <input type="text" id="editAssignmentTitle" name="title" class="form-input" required>
                </div>
                <div class="form-group">
                    <label for="editAssignmentDescription" class="form-label">Description *</label>
                    <textarea id="editAssignmentDescription" name="description" class="form-input" rows="5" required></textarea>
                </div>
                <div class="form-group">
                    <label for="editAssignmentDueDate" class="form-label">Due Date *</label>
                    <input type="datetime-local" id="editAssignmentDueDate" name="due_date" class="form-input" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeEditAssignmentModal()">Cancel</button>
                <button type="submit" class="btn btn-primary" id="editAssignmentBtn">Update Assignment</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>


<?php if (hasRole(ROLE_STUDENT)): ?>
<div id="submitModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Submit Assignment</h2>
            <button class="modal-close" onclick="closeSubmitModal()">&times;</button>
        </div>
        <form id="submitForm" onsubmit="handleSubmit(event)">
            <div class="modal-body">
                <input type="hidden" id="submitAssignmentId" name="assignment_id">
                <div style="margin-bottom:1.5rem;padding:1rem;background:var(--bg-secondary);border:2px solid var(--border-color);">
                    <p><strong>Assignment:</strong> <span id="submitAssignmentTitle"></span></p>
                    <p><strong>Due Date:</strong> <span id="submitDueDate"></span></p>
                </div>
                <div class="form-group">
                    <label for="submissionText" class="form-label">Your Submission *</label>
                    <textarea id="submissionText" name="submission_text" class="form-input" rows="10" required></textarea>
                </div>
                <div class="form-group">
                    <label style="display:flex;align-items:center;gap:0.5rem;">
                        <input type="checkbox" id="fileUploaded" name="file_uploaded" style="width:auto;">
                        I have attached a file with this submission
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeSubmitModal()">Cancel</button>
                <button type="submit" class="btn btn-primary" id="submitBtn">Submit</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<script>
const BASE_URL = '<?php echo BASE_URL; ?>';
const SUBJECT_ID = <?php echo $subjectId; ?>;
const USER_ROLE = <?php echo $_SESSION['role_id']; ?>;
const ROLE_STUDENT = <?php echo ROLE_STUDENT; ?>;
const ROLE_PROFESSOR = <?php echo ROLE_PROFESSOR; ?>;
</script>


<?php include __DIR__ . '/layouts/footer.php'; ?>