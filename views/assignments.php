<?php

require_once __DIR__ . '/../init.php';
requireLogin();

$pageTitle = hasRole(ROLE_STUDENT) ? 'My Assignments' : 'Manage Assignments';
$additionalJS = 'assignments.js';

include __DIR__ . '/layouts/header.php';
include __DIR__ . '/layouts/nav.php';
?>

<div class="dashboard-container">
    <div class="container">
        <div class="dashboard-header">
            <h1 class="animate-fade-in">
                <img src="<?php echo BASE_URL; ?>/pictures/memo.svg" alt="assignments" style="height:40px;width:40px;display:inline;vertical-align:middle;">
                <?php echo hasRole(ROLE_STUDENT) ? 'My Assignments' : 'Manage Assignments'; ?>
            </h1>
            <p class="dashboard-subtitle animate-fade-in-delay">
                <?php echo hasRole(ROLE_STUDENT) 
                    ? 'View, track, and submit your assignments' 
                    : 'Create and manage assignments for your subjects'; ?>
            </p>
        </div>

        <div id="alertMessage"></div>

        <?php if (hasRole(ROLE_PROFESSOR)): ?>
            <div class="card-3d" style="padding:1.5rem;margin-bottom:2rem;">
                <div class="row" style="display:flex;align-items:center;gap:1rem;">
                    <div style="flex:1;">
                        <label style="display:block;margin-bottom:0.5rem;font-weight:700;">Filter by Subject:</label>
                        <select id="subjectFilter" class="form-input" onchange="loadAssignments()" style="width:100%;max-width:300px;">
                            <option value="">All Subjects</option>
                        </select>
                    </div>
                    <div style="text-align:right;">
                        <button class="btn btn-primary" onclick="showCreateModal()">
                            Create Assignment
                        </button>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div style="border-bottom:3px solid var(--border-color);margin-bottom:2rem;">
                <div style="display:flex;gap:1rem;flex-wrap:wrap;">
                    <button class="tab-btn active" onclick="switchTab('all')" id="tab-all">All</button>
                    <button class="tab-btn" onclick="switchTab('pending')" id="tab-pending">Pending</button>
                    <button class="tab-btn" onclick="switchTab('submitted')" id="tab-submitted">Submitted</button>
                    <button class="tab-btn" onclick="switchTab('graded')" id="tab-graded">Graded</button>
                </div>
            </div>
        <?php endif; ?>
        <div class="dashboard-grid" id="assignmentsContent">
            <div style="grid-column:1/-1;text-align:center;padding:4rem 0;">
                <div style="font-size:3rem;">⏳</div>
                <p style="margin-top:1rem;color:var(--text-secondary);">Loading assignments...</p>
            </div>
        </div>
    </div>
</div>
<?php if (hasRole(ROLE_STUDENT)): ?>
<div id="submitModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Submit Assignment</h2>
            <button class="modal-close" onclick="closeSubmitModal()">&times;</button>
        </div>
        <form id="submitForm" onsubmit="handleSubmit(event)">
            <div class="modal-body">
                <input type="hidden" id="assignmentId" name="assignment_id">
                <div style="margin-bottom:1.5rem;padding:1rem;background:var(--bg-secondary);border:2px solid var(--border-color);">
                    <p><strong>Assignment:</strong> <span id="assignmentTitle"></span></p>
                    <p><strong>Due Date:</strong> <span id="assignmentDueDate"></span></p>
                </div>
                <div class="form-group">
                    <label for="submissionText" class="form-label">Your Submission *</label>
                    <textarea id="submissionText" name="submission_text" class="form-input" rows="10" required 
                              placeholder="Write your submission here..."></textarea>
                </div>
<div class="form-group" style="margin-top:1rem;">
    <label style="display:flex;align-items:center;gap:0.5rem;cursor:pointer;">
        <input type="checkbox" id="fileUploaded" style="width:auto;" onchange="updateFileUploadedHidden(this)">
        <span>I have attached a file with this submission</span>
    </label>
    <input type="hidden" id="fileUploadedHidden" name="file_uploaded" value="0">
    <small style="color:var(--text-secondary);display:block;margin-top:0.25rem;">
        Check this box if you are submitting additional files outside this system
    </small>
</div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeSubmitModal()">Cancel</button>
                <button type="submit" class="btn btn-primary" id="submitBtn">Submit</button>
            </div>
        </form>
    </div>
</div>

<div id="viewModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Submission Details</h2>
            <button class="modal-close" onclick="closeViewModal()">&times;</button>
        </div>
        <div class="modal-body" id="submissionDetails"></div>
    </div>
</div>
<?php endif; ?>

<?php if (hasRole(ROLE_PROFESSOR)): ?>
<div id="createModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Create Assignment</h2>
            <button class="modal-close" onclick="closeCreateModal()">&times;</button>
        </div>
        <form id="createForm" onsubmit="handleCreate(event)">
            <div class="modal-body">
                <div class="form-group">
                    <label for="createSubject" class="form-label">Subject *</label>
                    <select id="createSubject" name="subject_id" class="form-input" required onchange="loadTopicsForSubject(this.value, 'createTopic')">
                        <option value="">Select Subject</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="createTopic" class="form-label">Topic (Optional)</label>
                    <select id="createTopic" name="topic_id" class="form-input">
                        <option value="">General Assignment (No Topic)</option>
                    </select>
                    <small style="color:var(--text-secondary);display:block;margin-top:0.25rem;">
                        Select a subject first to see available topics
                    </small>
                </div>
                <div class="form-group">
                    <label for="createTitle" class="form-label">Title *</label>
                    <input type="text" id="createTitle" name="title" class="form-input" required>
                </div>
                <div class="form-group">
                    <label for="createDescription" class="form-label">Description *</label>
                    <textarea id="createDescription" name="description" class="form-input" rows="5" required></textarea>
                </div>
                <div class="form-group">
                    <label for="createDueDate" class="form-label">Due Date *</label>
                    <input type="datetime-local" id="createDueDate" name="due_date" class="form-input" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeCreateModal()">Cancel</button>
                <button type="submit" class="btn btn-primary" id="createBtn">Create</button>
            </div>
        </form>
    </div>
</div>

<div id="editModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Edit Assignment</h2>
            <button class="modal-close" onclick="closeEditModal()">&times;</button>
        </div>
        <form id="editForm" onsubmit="handleEdit(event)">
            <div class="modal-body">
                <input type="hidden" id="editAssignmentId" name="assignment_id">
                <div class="form-group">
                    <label for="editSubject" class="form-label">Subject *</label>
                    <select id="editSubject" name="subject_id" class="form-input" required disabled>
                        <option value="">Select Subject</option>
                    </select>
                    <small style="color:var(--text-secondary);display:block;margin-top:0.25rem;">
                        Subject cannot be changed when editing
                    </small>
                </div>
                <div class="form-group">
                    <label for="editTopic" class="form-label">Topic (Optional)</label>
                    <select id="editTopic" name="topic_id" class="form-input">
                        <option value="">General Assignment (No Topic)</option>
                    </select>
                    <small style="color:var(--text-secondary);display:block;margin-top:0.25rem;">
                        You can move this assignment to a different topic or make it general
                    </small>
                </div>
                <div class="form-group">
                    <label for="editTitle" class="form-label">Title *</label>
                    <input type="text" id="editTitle" name="title" class="form-input" required>
                </div>
                <div class="form-group">
                    <label for="editDescription" class="form-label">Description *</label>
                    <textarea id="editDescription" name="description" class="form-input" rows="5" required></textarea>
                </div>
                <div class="form-group">
                    <label for="editDueDate" class="form-label">Due Date *</label>
                    <input type="datetime-local" id="editDueDate" name="due_date" class="form-input" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeEditModal()">Cancel</button>
                <button type="submit" class="btn btn-primary" id="editBtn">Update</button>
            </div>
        </form>
    </div>
</div>

<div id="submissionsModal" class="modal">
    <div class="modal-content" style="max-width:900px;">
        <div class="modal-header">
            <h2 id="submissionsTitle">Assignment Submissions</h2>
            <button class="modal-close" onclick="closeSubmissionsModal()">&times;</button>
        </div>
        <div class="modal-body" id="submissionsContent"></div>
    </div>
</div>
<?php endif; ?>

<script>
const USER_ROLE = <?php echo $_SESSION['role_id']; ?>;
const ROLE_STUDENT = <?php echo ROLE_STUDENT; ?>;
const ROLE_PROFESSOR = <?php echo ROLE_PROFESSOR; ?>;
const BASE_URL = '<?php echo BASE_URL; ?>';
</script>

<?php include __DIR__ . '/layouts/footer.php'; ?>