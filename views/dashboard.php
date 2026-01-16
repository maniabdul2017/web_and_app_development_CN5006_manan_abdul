<?php

require_once __DIR__ . '/../init.php';
requireLogin();

$pageTitle = 'Dashboard';
$additionalJS = 'dashboard.js';
$additionalCSS = 'dashboard.css';
include __DIR__ . '/layouts/header.php';
include __DIR__ . '/layouts/nav.php';
?>

<div class="dashboard-container">
    <div class="container">
        <div class="dashboard-header">
            <h1 class="animate-fade-in">
                Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>! 
                <img src="<?php echo BASE_URL; ?>/pictures/waving-hand.svg" alt="waving-hand" style="height:40px;width:40px;display:inline;vertical-align:middle;">
            </h1>
            <p class="dashboard-subtitle animate-fade-in-delay">
                You are logged in as <strong><?php echo hasRole(ROLE_STUDENT) ? 'Student' : 'Professor'; ?></strong>
            </p>
        </div>

        <div class="dashboard-grid">
            <?php if (hasRole(ROLE_STUDENT)): ?>
                <div class="dashboard-card card-3d animate-fade-in stats-card">
                    <div class="card-icon">
                        <img src="<?php echo BASE_URL; ?>/pictures/books.svg" alt="books">
                    </div>
                    <h3>Enrolled Subjects</h3>
                    <p class="stat-number" id="enrolledSubjects">
                        <span class="loading-spinner">⏳</span>
                    </p>
                    <a href="<?php echo BASE_URL; ?>/views/subjects.php" class="btn btn-primary btn-small">View Subjects</a>
                </div>

                <div class="dashboard-card card-3d animate-fade-in-delay stats-card">
                    <div class="card-icon">
                        <img src="<?php echo BASE_URL; ?>/pictures/memo.svg" alt="memo">
                    </div>
                    <h3>Total Assignments</h3>
                    <p class="stat-number" id="totalAssignments">
                        <span class="loading-spinner">⏳</span>
                    </p>
                    <a href="<?php echo BASE_URL; ?>/views/assignments.php" class="btn btn-primary btn-small">View All</a>
                </div>

                <div class="dashboard-card card-3d animate-fade-in-delay-2 stats-card">
                    <div class="card-icon">
                        <img src="<?php echo BASE_URL; ?>/pictures/memo.svg" alt="pending">
                    </div>
                    <h3>Pending Submissions</h3>
                    <p class="stat-number" id="pendingAssignments">
                        <span class="loading-spinner">⏳</span>
                    </p>
                    <a href="<?php echo BASE_URL; ?>/views/assignments.php" class="btn btn-warning btn-small">Submit Now</a>
                </div>
                <div class="dashboard-card card-3d animate-fade-in-delay-4 card-wide">
                    <div class="card-icon">
                        <img src="<?php echo BASE_URL; ?>/pictures/memo.svg" alt="submissions">
                    </div>
                    <h3>Recent Submissions</h3>
                    <div id="recentSubmissions">
                        <div style="text-align:center;padding:2rem;">
                            <span class="loading-spinner" style="font-size:2rem;">⏳</span>
                            <p style="margin-top:0.5rem;">Loading...</p>
                        </div>
                    </div>
                </div>

                <div class="dashboard-card card-3d animate-fade-in-delay-5 card-wide">
                    <div class="card-icon">
                        <img src="<?php echo BASE_URL; ?>/pictures/calendar.svg" alt="deadlines">
                    </div>
                    <h3>Upcoming Deadlines</h3>
                    <div id="upcomingDeadlines">
                        <div style="text-align:center;padding:2rem;">
                            <span class="loading-spinner" style="font-size:2rem;">⏳</span>
                            <p style="margin-top:0.5rem;">Loading...</p>
                        </div>
                    </div>
                </div>

            <?php else: ?>
                <div class="dashboard-card card-3d animate-fade-in stats-card">
                    <div class="card-icon">
                        <img src="<?php echo BASE_URL; ?>/pictures/books.svg" alt="books">
                    </div>
                    <h3>Total Subjects</h3>
                    <p class="stat-number" id="totalSubjects">
                        <span class="loading-spinner">⏳</span>
                    </p>
                    <a href="<?php echo BASE_URL; ?>/views/subjects.php" class="btn btn-primary btn-small">Manage Subjects</a>
                </div>

                <div class="dashboard-card card-3d animate-fade-in-delay stats-card">
                    <div class="card-icon">
                        <img src="<?php echo BASE_URL; ?>/pictures/persons.svg" alt="persons">
                    </div>
                    <h3>Total Students</h3>
                    <p class="stat-number" id="totalStudents">
                        <span class="loading-spinner">⏳</span>
                    </p>
                    <a href="<?php echo BASE_URL; ?>/views/students.php" class="btn btn-primary btn-small">View Students</a>
                </div>

                <div class="dashboard-card card-3d animate-fade-in-delay-2 stats-card">
                    <div class="card-icon">
                        <img src="<?php echo BASE_URL; ?>/pictures/bar-chart.svg" alt="grading">
                    </div>
                    <h3>Pending Grading</h3>
                    <p class="stat-number" id="pendingGrading">
                        <span class="loading-spinner">⏳</span>
                    </p>
                    <a href="<?php echo BASE_URL; ?>/views/grading.php" class="btn btn-warning btn-small">Grade Now</a>
                </div>

                <div class="dashboard-card card-3d animate-fade-in-delay-3 stats-card">
                    <div class="card-icon">
                        <img src="<?php echo BASE_URL; ?>/pictures/bar-chart.svg" alt="graded">
                    </div>
                    <h3>Total Graded</h3>
                    <p class="stat-number" id="totalGraded">
                        <span class="loading-spinner">⏳</span>
                    </p>
                    <a href="<?php echo BASE_URL; ?>/views/grading.php" class="btn btn-primary btn-small">View All</a>
                </div>

                <div class="dashboard-card card-3d animate-fade-in-delay-4 card-wide">
                    <div class="card-icon">
                        <img src="<?php echo BASE_URL; ?>/pictures/memo.svg" alt="submissions">
                    </div>
                    <h3>Recent Submissions (Ungraded)</h3>
                    <div id="recentUngraded">
                        <div style="text-align:center;padding:2rem;">
                            <span class="loading-spinner" style="font-size:2rem;">⏳</span>
                            <p style="margin-top:0.5rem;">Loading...</p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
const BASE_URL = '<?php echo BASE_URL; ?>';
const USER_ROLE = <?php echo $_SESSION['role_id']; ?>;
const ROLE_STUDENT = <?php echo ROLE_STUDENT; ?>;
const ROLE_PROFESSOR = <?php echo ROLE_PROFESSOR; ?>;
</script>

<?php include __DIR__ . '/layouts/footer.php'; ?>