<?php


require_once __DIR__ . '/../init.php';
requireLogin();

$pageTitle = hasRole(ROLE_STUDENT) ? 'My Subjects' : 'My Classes';
$additionalJS = 'subjects.js';

include __DIR__ . '/layouts/header.php';
include __DIR__ . '/layouts/nav.php';
?>

<div class="dashboard-container">
    <div class="container">
        <div class="dashboard-header">
            <h1 class="animate-fade-in">
                <img src="<?php echo BASE_URL; ?>/pictures/books.svg" alt="books" style="height:40px;width:40px;display:inline;vertical-align:middle;">
                <?php echo hasRole(ROLE_STUDENT) ? 'My Subjects' : 'My Classes'; ?>
            </h1>
            <p class="dashboard-subtitle animate-fade-in-delay">
                <?php echo hasRole(ROLE_STUDENT) 
                    ? 'View your enrolled subjects and browse available courses' 
                    : 'Manage your subjects and view enrolled students'; ?>
            </p>
        </div>

        <div id="alertMessage"></div>

        <?php if (hasRole(ROLE_STUDENT)): ?>
            <div style="text-align:right;margin-bottom:2rem;">
                <button class="btn btn-primary" onclick="showBrowseModal()">
                    Browse All Subjects
                </button>
            </div>
        <?php else: ?>
            <div style="text-align:right;margin-bottom:2rem;">
                <button class="btn btn-primary" onclick="showCreateModal()">
                    Create New Subject
                </button>
            </div>
        <?php endif; ?>

        
        <div class="dashboard-grid" id="subjectsContent">
            <div class="text-center" style="grid-column:1/-1;padding:4rem 0;">
                <div class="loading-spinner" style="font-size:3rem;">⏳</div>
                <p style="margin-top:1rem;color:var(--text-secondary);">Loading subjects...</p>
            </div>
        </div>
    </div>
</div>


<?php if (hasRole(ROLE_STUDENT)): ?>
<div id="browseModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Browse All Subjects</h2>
            <button class="modal-close" onclick="closeBrowseModal()">&times;</button>
        </div>
        <div class="modal-body">
            <div class="form-group">
                <input type="text" id="searchSubjects" class="form-input" placeholder="Search subjects..." onkeyup="handleSearch(event)">
            </div>
            <div id="allSubjects" style="margin-top:1rem;">
                 <p style="text-align: center;">Loading...</p>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>


<?php if (hasRole(ROLE_PROFESSOR)): ?>
<div id="createModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Create New Subject</h2>
            <button class="modal-close" onclick="closeCreateModal()">&times;</button>
        </div>
        <form id="createSubjectForm" onsubmit="handleCreateSubject(event)">
            <div class="modal-body">
                <div class="form-group">
                    <label for="title" class="form-label">Subject Title *</label>
                    <input type="text" id="title" name="title" class="form-input" required>
                </div>
                <div class="form-group">
                    <label for="code" class="form-label">Subject Code *</label>
                    <input type="text" id="code" name="code" class="form-input" placeholder="e.g., CS101" required>
                </div>
                <div class="form-group">
                    <label for="description" class="form-label">Description *</label>
                    <textarea id="description" name="description" class="form-input" rows="4" required></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeCreateModal()">Cancel</button>
                <button type="submit" class="btn btn-primary" id="createBtn">Create Subject</button>
            </div>
        </form>
    </div>
</div>

<div id="editModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Edit Subject</h2>
            <button class="modal-close" onclick="closeEditModal()">&times;</button>
        </div>
        <form id="editSubjectForm" onsubmit="handleEditSubject(event)">
            <div class="modal-body">
                <input type="hidden" id="editSubjectId" name="subject_id">
                <div class="form-group">
                    <label for="editTitle" class="form-label">Subject Title *</label>
                    <input type="text" id="editTitle" name="title" class="form-input" required>
                </div>
                <div class="form-group">
                    <label for="editCode" class="form-label">Subject Code *</label>
                    <input type="text" id="editCode" name="code" class="form-input" required>
                </div>
                <div class="form-group">
                    <label for="editDescription" class="form-label">Description *</label>
                    <textarea id="editDescription" name="description" class="form-input" rows="4" required></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeEditModal()">Cancel</button>
                <button type="submit" class="btn btn-primary" id="editBtn">Update Subject</button>
            </div>
        </form>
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