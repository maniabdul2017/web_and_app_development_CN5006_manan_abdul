<?php
require_once __DIR__ . '/../init.php';
requireRole(ROLE_PROFESSOR);
$pageTitle = 'Grade Submissions';
$additionalJS = 'grading.js';
$additionalCSS = 'grading.css';
$submissionId = $_GET['submission'] ?? null;
include __DIR__ . '/layouts/header.php';
include __DIR__ . '/layouts/nav.php';
?>

<div class="dashboard-container">
    <div class="container">
        <div class="dashboard-header">
            <h1 class="animate-fade-in">
                <img src="<?php echo BASE_URL; ?>/pictures/bar-chart.svg" alt="grading" style="height:40px;width:40px;display:inline;vertical-align:middle;">
                Grade Student Submissions
            </h1>
            <p class="dashboard-subtitle animate-fade-in-delay">
                Review, evaluate, and provide feedback on student work
            </p>
        </div>

        <div id="alertMessage"></div>
        <div class="card-3d" style="padding:1.5rem;margin-bottom:2rem;">
            <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1.5rem;">
                <div style="display:flex;gap:2rem;flex-wrap:wrap;">
                    <div class="stat-box">
                        <div class="stat-label">Pending</div>
                        <div class="stat-value" id="pendingCount">0</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-label">Graded Today</div>
                        <div class="stat-value" id="gradedTodayCount">0</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-label">Total Graded</div>
                        <div class="stat-value" id="totalGradedCount">0</div>
                    </div>
                </div>
                
<div style="display:flex;gap:1rem;flex-wrap:wrap;">
    <div>
        <label style="display:block;margin-bottom:0.5rem;font-weight:700;font-size:0.9rem;">Filter by Subject:</label>
        <select id="subjectFilter" class="form-input" onchange="loadSubmissions()" style="min-width:200px;">
            <option value="">All Subjects</option>
        </select>
    </div>
    <div>
        <label style="display:block;margin-bottom:0.5rem;font-weight:700;font-size:0.9rem;">Status:</label>
        <select id="statusFilter" class="form-input" onchange="loadSubmissions()" style="min-width:150px;">
            <option value="ungraded">Pending Grading</option>
            <option value="graded">Graded</option>
            <option value="all">All Submissions</option>
        </select>
    </div>
    <div>
        <label style="display:block;margin-bottom:0.5rem;font-weight:700;font-size:0.9rem;">Sort by:</label>
        <select id="sortFilter" class="form-input" onchange="loadSubmissions()" style="min-width:150px;">
            <option value="date_asc">Oldest First</option>
            <option value="date_desc">Newest First</option>
            <option value="student">Student Name</option>
        </select>
    </div>
</div>
            </div>
        </div>
        <div id="ungradedList">
            <div style="text-align:center;padding:4rem 0;">
                <div style="font-size:3rem;">⏳</div>
                <p style="margin-top:1rem;">Loading submissions...</p>
            </div>
        </div>
    </div>
</div>

<div id="gradeModal" class="modal">
    <div class="modal-content modal-xlarge">
        <div class="modal-header">
            <h2>Grade Submission</h2>
            <button class="modal-close" onclick="closeGradeModal()">&times;</button>
        </div>
        <form id="gradeForm" onsubmit="handleGrade(event)">
            <div class="modal-body">
                <input type="hidden" id="submissionId" name="submission_id">
                
                <div class="info-grid">
                    <div class="info-card">
                        <h3 style="margin:0 0 1rem 0;color:var(--primary-color);font-size:1.1rem;">Assignment Details</h3>
                        <div class="info-row">
                            <strong>Title:</strong>
                            <span id="assignmentTitle"></span>
                        </div>
                        <div class="info-row">
                            <strong>Subject:</strong>
                            <span id="subjectTitle"></span>
                        </div>
                        <div class="info-row">
                            <strong>Due Date:</strong>
                            <span id="dueDate"></span>
                        </div>
                    </div>
                    
                    <div class="info-card">
                        <h3 style="margin:0 0 1rem 0;color:var(--secondary-color);font-size:1.1rem;">Student Information</h3>
                        <div class="info-row">
                            <strong>Student:</strong>
                            <span id="studentName"></span>
                        </div>
                        <div class="info-row">
                            <strong>Submitted:</strong>
                            <span id="submittedAt"></span>
                        </div>
                        <div class="info-row">
                            <strong>File Attached:</strong>
                            <span id="fileUploaded"></span>
                        </div>
                        <div class="info-row">
                            <strong>Status:</strong>
                            <span id="submissionStatus"></span>
                        </div>
                    </div>
                </div>
                
                <div style="margin:2rem 0;">
                    <h3 style="margin-bottom:1rem;color:var(--text-primary);display:flex;align-items:center;gap:0.5rem;">
                        <img src="<?php echo BASE_URL; ?>/pictures/memo.svg" alt="submission" style="height:20px;">
                        Student's Submission
                    </h3>
                    <div class="submission-text" id="submissionText"></div>
                </div>
                
                <div class="grading-section">
                    <div class="grade-input-container">
                        <label for="grade" class="form-label" style="font-size:1.1rem;">Grade (0-10) *</label>
                        <input type="number" id="grade" name="grade" class="grade-input" 
                               min="0" max="10" step="0.01" required 
                               placeholder="Enter grade"
                               oninput="updateGradeBar()">
                        <div class="grade-progress-container" style="margin-top:1rem;">
                            <div id="gradeBar" class="grade-progress-bar"></div>
                        </div>
                        <div id="gradeDescription" style="margin-top:0.5rem;font-weight:700;text-align:center;"></div>
                    </div>
                    
                    <div class="feedback-container">
                        <label for="feedback" class="form-label" style="font-size:1.1rem;">Feedback for Student</label>
                        <textarea id="feedback" name="feedback" class="form-input" rows="6" 
                                  placeholder="Provide constructive feedback to help the student improve..."></textarea>
                        <small style="color:var(--text-secondary);display:block;margin-top:0.5rem;">
                            💡 Tip: Specific feedback helps students understand their strengths and areas for improvement
                        </small>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeGradeModal()">Cancel</button>
                <button type="submit" class="btn btn-primary" id="gradeBtn">
                    Submit Grade
                </button>
            </div>
        </form>
    </div>
</div>

<script>
const BASE_URL = '<?php echo BASE_URL; ?>';
const INITIAL_SUBMISSION_ID = <?php echo $submissionId ? $submissionId : 'null'; ?>;
</script>



<?php include __DIR__ . '/layouts/footer.php'; ?>