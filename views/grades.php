<?php


require_once __DIR__ . '/../init.php';
requireRole(ROLE_STUDENT);

$pageTitle = 'My Grades';
$additionalJS = 'grades.js';
$additionalCSS = 'grades.css';
include __DIR__ . '/layouts/header.php';
include __DIR__ . '/layouts/nav.php';
?>

<div class="dashboard-container">
    <div class="container">
        <div class="dashboard-header">
            <h1 class="animate-fade-in">
                <img src="<?php echo BASE_URL; ?>/pictures/bar-chart.svg" alt="grades" style="height:40px;width:40px;display:inline;vertical-align:middle;">
                My Academic Performance
            </h1>
            <p class="dashboard-subtitle animate-fade-in-delay">
                Track your grades, progress, and achievements
            </p>
        </div>

        <div id="alertMessage"></div>

        
        <div class="dashboard-grid" style="margin-bottom:2rem;">
            <div class="dashboard-card card-3d stats-card animate-fade-in-delay">
                <div class="card-icon">
                    <img src="<?php echo BASE_URL; ?>/pictures/memo.svg" alt="assignments">
                </div>
                <h3>Total Assignments</h3>
                <p class="stat-number" id="totalAssignments">-</p>
                <div style="display:flex;gap:0.5rem;justify-content:center;margin-top:0.5rem;">
                    <span class="badge badge-green" id="gradedCount">0 Graded</span>
                    <span class="badge badge-orange" id="pendingCount">0 Pending</span>
                </div>
            </div>
            
            <div class="dashboard-card card-3d stats-card animate-fade-in-delay-2">
                <div class="card-icon">
                    <img src="<?php echo BASE_URL; ?>/pictures/books.svg" alt="subjects">
                </div>
                <h3>Enrolled Subjects</h3>
                <p class="stat-number" id="enrolledCount">-</p>
            </div>
        </div>

        <div class="card-3d" style="margin-bottom:2rem;">
            <div style="padding:1.5rem;border-bottom:3px solid var(--border-color);display:flex;justify-content:space-between;align-items:center;">
                <h2 style="margin:0;">
                    <img src="<?php echo BASE_URL; ?>/pictures/books.svg" alt="subjects" style="height:24px;width:24px;display:inline;vertical-align:middle;"> 
                    Performance by Subject
                </h2>
                <select id="statusFilter" class="form-input" style="width:auto;padding:0.5rem 1rem;" onchange="filterSubjects()">
                    <option value="all">All Subjects</option>
                    <option value="active">Active Only</option>
                    <option value="completed">Completed Only</option>
                </select>
            </div>
            <div id="subjectGrades" style="padding:1.5rem;">
                <div style="text-align:center;padding:3rem 0;">
                    <div style="font-size:2rem;">⏳</div>
                    <p style="margin-top:1rem;">Loading subjects...</p>
                </div>
            </div>
        </div>

        <div class="card-3d">
            <div style="padding:1.5rem;border-bottom:3px solid var(--border-color);">
                <h2 style="margin:0;">
                    <img src="<?php echo BASE_URL; ?>/pictures/memo.svg" alt="assignments" style="height:24px;width:24px;display:inline;vertical-align:middle;"> 
                    Recent Graded Assignments
                </h2>
            </div>
            <div id="gradedAssignments" style="padding:1.5rem;">
                <div style="text-align:center;padding:3rem 0;">
                    <div style="font-size:2rem;">⏳</div>
                    <p style="margin-top:1rem;">Loading assignments...</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="gradeModal" class="modal">
    <div class="modal-content modal-large">
        <div class="modal-header">
            <h2>Assignment Details & Grade</h2>
            <button class="modal-close" onclick="closeGradeModal()">&times;</button>
        </div>
        <div class="modal-body" id="gradeDetails"></div>
    </div>
</div>

<script>
const BASE_URL = '<?php echo BASE_URL; ?>';
</script>

<?php include __DIR__ . '/layouts/footer.php'; ?>