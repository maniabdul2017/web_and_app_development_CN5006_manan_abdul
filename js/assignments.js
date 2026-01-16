document.addEventListener('DOMContentLoaded', function() {
    if (USER_ROLE === ROLE_STUDENT) {
        initStudentView();
    } else if (USER_ROLE === ROLE_PROFESSOR) {
        initProfessorView();
    }
});

let currentTab = 'all';
let allAssignments = [];

function updateFileUploadedHidden(checkbox) {
    document.getElementById('fileUploadedHidden').value = checkbox.checked ? '1' : '0';
}
function initStudentView() {
    loadAllAssignments();
}

async function loadAllAssignments() {
    try {
        const data = await apiRequest(`${BASE_URL}/api/assignments-handler.php?action=getStudentAssignments`);
        allAssignments = data.assignments;
        displayAssignmentsByTab(currentTab);
    } catch (error) {
        console.error('Error:', error);
    }
}

function switchTab(tab) {
    currentTab = tab;
    document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
    document.getElementById(`tab-${tab}`).classList.add('active');
    displayAssignmentsByTab(tab);
}

function displayAssignmentsByTab(tab) {
    let filtered = allAssignments;
    
    if (tab === 'pending') {
        filtered = allAssignments.filter(a => !a.submission_id);
    } else if (tab === 'submitted') {
        filtered = allAssignments.filter(a => a.submission_id && !a.grade);
    } else if (tab === 'graded') {
        filtered = allAssignments.filter(a => a.grade !== null);
    }
    
    displayAssignments(filtered);
}

function displayAssignments(assignments) {
    const container = document.getElementById('assignmentsContent');
    
    if (assignments.length === 0) {
        showEmptyState('assignmentsContent', '📋', 'No assignments found');
        return;
    }
    
    let html = '';
    assignments.forEach((assignment, index) => {
        let statusBadge, actionButton;
        const isPastDue = isOverdue(assignment.due_date);
        
        if (assignment.grade !== null) {
            const gradeColor = getGradeColor(assignment.grade);
            statusBadge = `<span style="background:${gradeColor};color:white;padding:0.25rem 0.75rem;font-size:0.8rem;font-weight:700;border:2px solid var(--border-color);">GRADED: ${assignment.grade}/10</span>`;
            actionButton = `<button class="btn btn-secondary btn-small" onclick="viewSubmission(${assignment.submission_id})">View Grade</button>`;
        } else if (assignment.submission_id) {
            statusBadge = '<span style="background:var(--secondary-color);color:white;padding:0.25rem 0.75rem;font-size:0.8rem;font-weight:700;border:2px solid var(--border-color);">SUBMITTED</span>';
            if (!isPastDue) {
                actionButton = `<button class="btn btn-secondary btn-small" onclick="editSubmission(${assignment.id}, ${assignment.submission_id})">Edit Submission</button>`;
            } else {
                actionButton = `<button class="btn btn-secondary btn-small" disabled>Awaiting Grade</button>`;
            }
        } else if (isPastDue) {
            statusBadge = '<span style="background:#dc3545;color:white;padding:0.25rem 0.75rem;font-size:0.8rem;font-weight:700;border:2px solid var(--border-color);">⚠️ OVERDUE</span>';
            actionButton = `<button class="btn btn-secondary btn-small" disabled title="Deadline passed">Cannot Submit</button>`;
        } else {
            statusBadge = `<span style="background:var(--primary-color);color:white;padding:0.25rem 0.75rem;font-size:0.8rem;font-weight:700;border:2px solid var(--border-color);">PENDING</span>`;
            actionButton = `<button class="btn btn-primary btn-small" onclick="openSubmitModalById(${assignment.id})">Submit</button>`;
        }
        
        html += `
            <div class="dashboard-card card-3d animate-fade-in-delay-${index % 6}" 
                 data-assignment-id="${assignment.id}" 
                 data-assignment-title="${escapeHtml(assignment.title)}" 
                 data-assignment-due="${assignment.due_date}">
                <div class="card-icon">
                    <img src="${BASE_URL}/pictures/memo.svg" alt="assignment">
                </div>
                <div style="display:flex;justify-content:space-between;align-items:start;margin-bottom:1rem;flex-wrap:wrap;gap:0.5rem;">
                    <h3 style="flex:1;margin-right:1rem;">${escapeHtml(assignment.title)}</h3>
                    ${statusBadge}
                </div>
                <p style="color:var(--text-secondary);margin-bottom:0.5rem;font-weight:700;">${escapeHtml(assignment.subject_title)}</p>
                <p style="color:var(--text-secondary);margin-bottom:0.25rem;font-weight:700;font-size:0.9rem;">${escapeHtml(assignment.subject_code || '')}</p>
                <p style="color:var(--text-light);margin-bottom:1rem;">Due: ${formatDate(assignment.due_date)}</p>
                ${actionButton}
            </div>
        `;
    });
    
    container.innerHTML = html;
}

function openSubmitModalById(assignmentId) {
    const card = document.querySelector(`[data-assignment-id="${assignmentId}"]`);
    if (card) {
        const title = card.getAttribute('data-assignment-title');
        const dueDate = card.getAttribute('data-assignment-due');
        openSubmitModal(assignmentId, title, dueDate);
    }
}

function openSubmitModal(id, title, dueDate) {
    if (isOverdue(dueDate)) {
        showNotification('This assignment deadline has passed. You cannot submit it.', 'error');
        return;
    }
    
    document.getElementById('assignmentId').value = id;
    document.getElementById('assignmentTitle').textContent = title;
    document.getElementById('assignmentDueDate').textContent = formatDate(dueDate);
    document.getElementById('submissionText').value = '';
    document.getElementById('fileUploaded').checked = false;
    document.getElementById('fileUploadedHidden').value = '0'; 
    document.getElementById('submitBtn').textContent = 'Submit';
    openModal('submitModal');
}

async function editSubmission(assignmentId, submissionId) {
    try {
        const data = await apiRequest(`${BASE_URL}/api/submissions-handler.php?action=getSubmission&id=${submissionId}`);
        
        if (isOverdue(data.submission.due_date)) {
            showNotification('This assignment deadline has passed. You cannot edit your submission.', 'error');
            return;
        }
        
        document.getElementById('assignmentId').value = assignmentId;
        document.getElementById('assignmentTitle').textContent = data.submission.assignment_title;
        document.getElementById('assignmentDueDate').textContent = formatDate(data.submission.due_date);
        document.getElementById('submissionText').value = data.submission.submission_text;
         const hasFile = data.submission.file_uploaded == 1;
        document.getElementById('fileUploaded').checked = hasFile;
        document.getElementById('fileUploadedHidden').value = hasFile ? '1' : '0'; 
        document.getElementById('submitBtn').textContent = 'Update Submission';
        openModal('submitModal');
    } catch (error) {
        showNotification('Error loading submission', 'error');
    }
}

function closeSubmitModal() {
    closeModal('submitModal');
}

async function handleSubmit(e) {
    e.preventDefault();
    
    const originalText = document.getElementById('submitBtn').textContent;
    
    try {
        await handleFormSubmit(
            e.target,
            `${BASE_URL}/api/submissions-handler.php?action=submitAssignment`,
            'submitBtn',
            () => {
                showNotification(originalText === 'Update Submission' ? 'Submission updated!' : 'Assignment submitted!', 'success');
                closeSubmitModal();
                loadAllAssignments();
            }
        );
    } catch (error) {
    }
}

async function viewSubmission(submissionId) {
    try {
        const data = await apiRequest(`${BASE_URL}/api/submissions-handler.php?action=getSubmission&id=${submissionId}`);
        const sub = data.submission;
        
        let html = `
            <div style="margin-bottom:1rem;"><strong>Assignment:</strong> ${escapeHtml(sub.assignment_title)}</div>
            <div style="margin-bottom:1rem;"><strong>Submitted:</strong> ${formatDate(sub.submitted_at)}</div>
            <div style="margin-bottom:1rem;"><strong>File Attached:</strong> ${sub.file_uploaded == 1 ? '✓ Yes' : '✗ No'}</div>
            <div style="margin-bottom:1.5rem;padding:1rem;background:var(--bg-secondary);border:2px solid var(--border-color);">
                <strong>Your Submission:</strong>
                <div style="margin-top:0.5rem;white-space:pre-wrap;">${escapeHtml(sub.submission_text)}</div>
            </div>
        `;
        
        if (sub.grade) {
            const gradeColor = getGradeColor(sub.grade);
            html += `<div style="margin-bottom:1rem;"><strong>Grade:</strong> <span style="font-size:1.5rem;font-weight:900;color:${gradeColor};">${sub.grade}/10</span></div>`;
        }
        
        if (sub.feedback) {
            html += `<div style="padding:1rem;background:var(--bg-secondary);border-left:4px solid var(--accent-color);"><strong>Feedback:</strong><div style="margin-top:0.5rem;">${escapeHtml(sub.feedback)}</div></div>`;
        }
        
        document.getElementById('submissionDetails').innerHTML = html;
        openModal('viewModal');
    } catch (error) {
        showNotification('Error loading submission', 'error');
    }
}

function closeViewModal() {
    closeModal('viewModal');
}


function initProfessorView() {
    loadSubjects();
    loadAssignments();
}

async function loadSubjects() {
    try {
        const data = await apiRequest(`${BASE_URL}/api/subjects-handler.php?action=getProfessorSubjects`);
        
        const filterSelect = document.getElementById('subjectFilter');
        const createSelect = document.getElementById('createSubject');
        const editSelect = document.getElementById('editSubject');
        
        data.subjects.forEach(s => {
            filterSelect.innerHTML += `<option value="${s.id}">${escapeHtml(s.title)}</option>`;
            createSelect.innerHTML += `<option value="${s.id}">${escapeHtml(s.title)}</option>`;
            if (editSelect) editSelect.innerHTML += `<option value="${s.id}">${escapeHtml(s.title)}</option>`;
        });
    } catch (error) {
        console.error('Error:', error);
    }
}

async function loadTopicsForSubject(subjectId, targetSelectId) {
    const topicSelect = document.getElementById(targetSelectId);
    topicSelect.innerHTML = '<option value="">General Assignment (No Topic)</option>';
    
    if (!subjectId) return;
    
    try {
        const data = await apiRequest(`${BASE_URL}/api/topics-handler.php?action=getSubjectTopics&subject_id=${subjectId}`);
        
        if (data.topics.length > 0) {
            data.topics.forEach(topic => {
                topicSelect.innerHTML += `<option value="${topic.id}">${escapeHtml(topic.title)}</option>`;
            });
        }
    } catch (error) {
        console.error('Error loading topics:', error);
    }
}

async function loadAssignments() {
    const container = document.getElementById('assignmentsContent');
    showLoading('assignmentsContent');
    
    try {
        const subjectsData = await apiRequest(`${BASE_URL}/api/subjects-handler.php?action=getProfessorSubjects`);
        
        if (subjectsData.subjects.length === 0) {
            showEmptyState('assignmentsContent', '📚', 'No subjects found. Create a subject first.');
            return;
        }
        
        const subjectId = document.getElementById('subjectFilter').value;
        let allAssignments = [];
        
        for (const subject of subjectsData.subjects) {
            if (subjectId && subject.id != subjectId) continue;
            
            const data = await apiRequest(`${BASE_URL}/api/assignments-handler.php?action=getSubjectAssignments&subject_id=${subject.id}`);
            
            if (data.assignments.length > 0) {
                data.assignments.forEach(a => {
                    a.subject_title = subject.title;
                    a.subject_code = subject.code;
                    allAssignments.push(a);
                });
            }
        }
        
        if (allAssignments.length === 0) {
            showEmptyState('assignmentsContent', '📋', 'No assignments found', {
                text: 'Create First Assignment',
                action: 'showCreateModal()'
            });
            return;
        }
        
        let html = '';
        allAssignments.forEach((assignment, index) => {
            const ungraded = (assignment.submission_count || 0) - (assignment.graded_count || 0);
            const isPastDue = isOverdue(assignment.due_date);
            const editButton = `<button class="btn btn-secondary btn-small" onclick="showEditAssignmentModalById(${assignment.id})">Edit</button>`;
            
            html += `
                <div class="dashboard-card card-3d animate-fade-in-delay-${index % 6}" 
                     data-assignment-id="${assignment.id}"
                     data-subject-id="${assignment.subject_id}"
                     data-topic-id="${assignment.topic_id || ''}"
                     data-title="${escapeHtml(assignment.title)}"
                     data-description="${escapeHtml(assignment.description)}"
                     data-due-date="${assignment.due_date}">
                    <div class="card-icon">
                        <img src="${BASE_URL}/pictures/memo.svg" alt="assignment">
                    </div>
                    <h3>${escapeHtml(assignment.title)}</h3>
                    <p style="color:var(--text-secondary);margin-bottom:0.5rem;font-weight:700;">${escapeHtml(assignment.subject_title)}</p>
                    <p style="color:var(--text-secondary);margin-bottom:0.5rem;font-weight:700;font-size:0.9rem;">${escapeHtml(assignment.subject_code || '')}</p>
                    <p style="color:var(--text-light);margin-bottom:0.5rem;">Due: ${formatDate(assignment.due_date)}</p>
                    ${isPastDue ? '<p style="color:#dc3545;font-weight:700;margin-bottom:1rem;">⚠️ Deadline Passed</p>' : '<p style="margin-bottom:1rem;"></p>'}
                    <div style="margin-bottom:1rem;">
                        <span style="background:var(--primary-color);color:white;padding:0.25rem 0.5rem;font-size:0.75rem;font-weight:700;border:2px solid var(--border-color);margin-right:0.5rem;">${assignment.submission_count || 0} Submissions</span>
                        <span style="background:#ffc107;color:#000;padding:0.25rem 0.5rem;font-size:0.75rem;font-weight:700;border:2px solid var(--border-color);">${ungraded} Ungraded</span>
                    </div>
                    <div style="display:flex;gap:0.5rem;flex-wrap:wrap;">
                        ${editButton}
                        <button class="btn btn-secondary btn-small" onclick="viewSubmissionsByAssignment(${assignment.id})">Submissions</button>
                    </div>
                </div>
            `;
        });
        
        container.innerHTML = html;
    } catch (error) {
        showError('assignmentsContent', 'Error loading assignments');
    }
}

function showCreateModal() {
    openModal('createModal');
    document.getElementById('createForm').reset();
    document.getElementById('createTopic').innerHTML = '<option value="">General Assignment (No Topic)</option>';
}

function closeCreateModal() {
    closeModal('createModal');
}

async function handleCreate(e) {
    e.preventDefault();
    
    try {
        await handleFormSubmit(
            e.target,
            `${BASE_URL}/api/assignments-handler.php?action=createAssignment`,
            'createBtn',
            () => {
                showNotification('Assignment created successfully!', 'success');
                closeCreateModal();
                loadAssignments();
            }
        );
    } catch (error) {
        // Error already handled
    }
}

async function showEditAssignmentModalById(assignmentId) {
    const card = document.querySelector(`[data-assignment-id="${assignmentId}"]`);
    if (card) {
        const subjectId = card.getAttribute('data-subject-id');
        const topicId = card.getAttribute('data-topic-id');
        const title = card.getAttribute('data-title');
        const description = card.getAttribute('data-description');
        const dueDate = card.getAttribute('data-due-date');
        
        await showEditAssignmentModal(assignmentId, subjectId, topicId, title, description, dueDate);
    }
}

async function showEditAssignmentModal(id, subjectId, topicId, title, description, dueDate) {
    await loadTopicsForSubject(subjectId, 'editTopic');
    
    document.getElementById('editAssignmentId').value = id;
    document.getElementById('editSubject').value = subjectId;
    document.getElementById('editTopic').value = topicId || '';
    document.getElementById('editTitle').value = title;
    document.getElementById('editDescription').value = description;
    
    const form = document.getElementById('editForm');
    let hiddenSubject = document.getElementById('editSubjectHidden');
    if (!hiddenSubject) {
        hiddenSubject = document.createElement('input');
        hiddenSubject.type = 'hidden';
        hiddenSubject.id = 'editSubjectHidden';
        hiddenSubject.name = 'subject_id';
        form.appendChild(hiddenSubject);
    }
    hiddenSubject.value = subjectId;
    
    const date = new Date(dueDate);
    const formattedDate = date.getFullYear() + '-' + 
        String(date.getMonth() + 1).padStart(2, '0') + '-' + 
        String(date.getDate()).padStart(2, '0') + 'T' + 
        String(date.getHours()).padStart(2, '0') + ':' + 
        String(date.getMinutes()).padStart(2, '0');
    document.getElementById('editDueDate').value = formattedDate;
    
    openModal('editModal');
}

function closeEditModal() {
    closeModal('editModal');
}

async function handleEdit(e) {
    e.preventDefault();
    
    try {
        await handleFormSubmit(
            e.target,
            `${BASE_URL}/api/assignments-handler.php?action=updateAssignment`,
            'editBtn',
            () => {
                showNotification('Assignment updated successfully!', 'success');
                closeEditModal();
                loadAssignments();
            }
        );
    } catch (error) {
        
    }
}

function viewSubmissionsByAssignment(assignmentId) {
    const card = document.querySelector(`[data-assignment-id="${assignmentId}"]`);
    const title = card ? card.getAttribute('data-title') : 'Assignment';
    viewSubmissions(assignmentId, title);
}

async function viewSubmissions(assignmentId, title) {
    document.getElementById('submissionsTitle').textContent = `Submissions - ${title}`;
    showLoading('submissionsContent');
    openModal('submissionsModal');
    
    try {
        const data = await apiRequest(`${BASE_URL}/api/submissions-handler.php?action=getAssignmentSubmissions&assignment_id=${assignmentId}`);
        
        if (data.submissions.length > 0) {
            let html = '<table class="table" style="width:100%;border-collapse:collapse;"><thead style="background:var(--bg-secondary);"><tr><th style="padding:1rem;border:2px solid var(--border-color);">Student</th><th style="padding:1rem;border:2px solid var(--border-color);">Submitted</th><th style="padding:1rem;border:2px solid var(--border-color);">File</th><th style="padding:1rem;border:2px solid var(--border-color);">Grade</th><th style="padding:1rem;border:2px solid var(--border-color);">Actions</th></tr></thead><tbody>';
            
            data.submissions.forEach(sub => {
                const gradeDisplay = sub.grade 
                    ? `<span style="background:var(--accent-color);color:white;padding:0.25rem 0.5rem;font-weight:700;">${sub.grade}/10</span>`
                    : '<span style="background:#ffc107;color:#000;padding:0.25rem 0.5rem;font-weight:700;">Not graded</span>';
                
                const fileDisplay = sub.file_uploaded == 1 ? '✓' : '✗';
                
                html += `
                    <tr>
                        <td style="padding:1rem;border:2px solid var(--border-color);">${escapeHtml(sub.username)}</td>
                        <td style="padding:1rem;border:2px solid var(--border-color);">${formatDate(sub.submitted_at)}</td>
                        <td style="padding:1rem;border:2px solid var(--border-color);text-align:center;">${fileDisplay}</td>
                        <td style="padding:1rem;border:2px solid var(--border-color);">${gradeDisplay}</td>
                        <td style="padding:1rem;border:2px solid var(--border-color);">
                            <a href="${BASE_URL}/views/grading.php?submission=${sub.id}" class="btn btn-primary btn-small">Grade</a>
                        </td>
                    </tr>
                `;
            });
            
            html += '</tbody></table>';
            document.getElementById('submissionsContent').innerHTML = html;
        } else {
            showEmptyState('submissionsContent', '📋', 'No submissions yet');
        }
    } catch (error) {
        showError('submissionsContent', 'Error loading submissions');
    }
}

function closeSubmissionsModal() {
    closeModal('submissionsModal');
}