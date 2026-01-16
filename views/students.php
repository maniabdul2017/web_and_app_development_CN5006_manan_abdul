<?php
require_once __DIR__ . '/../init.php';
requireLogin();
requireRole(ROLE_PROFESSOR);

$pageTitle = 'Students';
$additionalJS = 'students.js';
$additionalCSS = 'students.css';
include __DIR__ . '/layouts/header.php';
include __DIR__ . '/layouts/nav.php';
?>

<div class="dashboard-container">
    <div class="container">
        <div class="dashboard-header">
            <h1 class="animate-fade-in">
                <img src="<?php echo BASE_URL; ?>/pictures/persons.svg" alt="students" style="height:40px;width:40px;display:inline;vertical-align:middle;">
                Students Management
            </h1>
            <p class="dashboard-subtitle animate-fade-in-delay">
                View and manage students enrolled in your subjects
                <span style="display:inline-block;margin-left:1rem;padding:0.25rem 0.75rem;background:var(--accent-color);color:white;font-size:0.8rem;border:2px solid var(--border-color);font-weight:900;">
                    🤖 AUTO GRADES ENABLED
                </span>
            </p>
        </div>

        <div id="alertMessage"></div>

 <div class="alert-card professor-alert">
    <div class="alert-header">
        <span class="alert-badge">IMPORTANT</span>
    </div>
    <div class="alert-body">
        <h4 class="alert-title">Automatic Final Grade Calculation</h4>
        <p class="alert-text">
            <strong>How it works:</strong> When you grade an assignment, the student's final grade 
            automatically recalculates based on their assignment average. 
            <br><br>
            <strong>Need to adjust?</strong> Click "View Details" on any student to see their 
            calculated grade and manually override it if necessary.
        </p>
    </div>
</div>
        <div class="card-3d" style="padding:1.5rem;margin-bottom:2rem;">
            <div class="row" style="display:flex;gap:1rem;flex-wrap:wrap;align-items:end;">
                <div style="flex:1;min-width:200px;">
                    <label style="display:block;margin-bottom:0.5rem;font-weight:700;">Filter by Subject:</label>
                    <select id="subjectFilter" class="form-input" onchange="loadStudents()">
                        <option value="">All Subjects</option>
                    </select>
                </div>
                <div style="flex:1;min-width:200px;">
                    <label style="display:block;margin-bottom:0.5rem;font-weight:700;">Search Student:</label>
                    <input type="text" id="searchStudent" class="form-input" placeholder="Search by name..." onkeyup="handleSearch()">
                </div>
                <div>
                    <button class="btn btn-secondary" onclick="resetFilters()">Reset Filters</button>
                </div>
            </div>
        </div>

        <div id="studentsContent">
            <div style="text-align:center;padding:4rem 0;">
                <div style="font-size:3rem;">⏳</div>
                <p style="margin-top:1rem;color:var(--text-secondary);">Loading students...</p>
            </div>
        </div>
    </div>
</div>

<div id="studentDetailsModal" class="modal">
    <div class="modal-content modal-large">
        <div class="modal-header">
            <h2 id="studentModalTitle">Student Details</h2>
            <button class="modal-close" onclick="closeStudentDetailsModal()">&times;</button>
        </div>
        <div class="modal-body" id="studentDetailsContent">
            
        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary" onclick="closeStudentDetailsModal()">Close</button>
        </div>
    </div>
</div>


<div id="updateGradeModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Manual Grade Override</h2>
            <button class="modal-close" onclick="closeUpdateGradeModal()">&times;</button>
        </div>
        <form id="updateGradeForm" onsubmit="handleUpdateGrade(event)">
            <div class="modal-body">
                <input type="hidden" id="gradeEnrollmentId" name="enrollment_id">
                
                
                <div style="margin-bottom:1.5rem;padding:1rem;background:#fff3cd;border:3px solid #ffc107;color:#856404;">
                    <div style="display:flex;align-items:center;gap:0.75rem;">
                        <div style="font-size:1.5rem;">⚠️</div>
                        <div>
                            <strong style="display:block;margin-bottom:0.25rem;">Manual Override</strong>
                            <p style="margin:0;font-size:0.9rem;">
                                This will override the automatically calculated grade. The system will not recalculate this grade unless you use the "Recalc" button.
                            </p>
                        </div>
                    </div>
                </div>
                
                <div style="margin-bottom:1.5rem;padding:1rem;background:var(--bg-secondary);border:2px solid var(--border-color);">
                    <p><strong>Student:</strong> <span id="gradeStudentName"></span></p>
                    <p><strong>Subject:</strong> <span id="gradeSubjectName"></span></p>
                    <p id="calcAverageRow" style="margin:0.5rem 0;padding:0.5rem;background:#e7f3ff;border:2px solid #0066cc;">
                        <strong>🤖 Calculated Average:</strong> <span id="gradeCalcAverage" style="font-size:1.2rem;font-weight:900;color:#0066cc;"></span>
                        <br><small style="color:#666;">This is auto-calculated from graded assignments</small>
                    </p>
                    <p style="margin:0;"><strong>Current Final Grade:</strong> <span id="gradeCurrentGrade" style="font-size:1.1rem;font-weight:900;"></span></p>
                </div>
                
                <div class="form-group">
                    <label for="finalGrade" class="form-label">New Final Grade (0-10) *</label>
                    <input type="number" id="finalGrade" name="final_grade" class="form-input" 
                           min="0" max="10" step="0.01" required>
                    <small style="color:var(--text-secondary);display:block;margin-top:0.25rem;">
                        ⚠️ This will replace the current grade and mark it as manually overridden
                    </small>
                </div>
                
                <div class="form-group">
                    <label style="display:flex;align-items:center;gap:0.5rem;">
                        <input type="checkbox" id="markCompleted" name="mark_completed" style="width:auto;">
                        Mark enrollment as completed
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeUpdateGradeModal()">Cancel</button>
                <button type="submit" class="btn btn-primary" id="updateGradeBtn">
                    Override Grade
                </button>
            </div>
        </form>
    </div>
</div>



<script>
const BASE_URL = '<?php echo BASE_URL; ?>';
const ROLE_PROFESSOR = <?php echo ROLE_PROFESSOR; ?>;
</script>

<?php include __DIR__ . '/layouts/footer.php'; ?>