let allSubmissions = [];
let currentSort = 'date_asc';

document.addEventListener('DOMContentLoaded', function() {
    loadSubjects();
    loadStatistics();
    loadSubmissions();
    
    if (INITIAL_SUBMISSION_ID) {
        setTimeout(() => openGradeModal(INITIAL_SUBMISSION_ID), 1000);
    }
});


async function loadSubjects() {
    try {
        const data = await apiRequest(`${BASE_URL}/api/subjects-handler.php?action=getProfessorSubjects`);
        
        const select = document.getElementById('subjectFilter');
        data.subjects.forEach(subject => {
            select.innerHTML += `<option value="${subject.id}">${escapeHtml(subject.title)}</option>`;
        });
    } catch (error) {
        console.error('Error:', error);
    }
}

async function loadStatistics() {
    try {
        const ungradedData = await apiRequest(`${BASE_URL}/api/submissions-handler.php?action=getUngradedSubmissions`);
        document.getElementById('pendingCount').textContent = ungradedData.submissions.length;
        
        const gradedData = await apiRequest(`${BASE_URL}/api/submissions-handler.php?action=getGradedSubmissionsForProfessor`);
        document.getElementById('totalGradedCount').textContent = gradedData.submissions.length;
        
        const today = new Date().toISOString().split('T')[0];
        const gradedToday = gradedData.submissions.filter(s => {
            const gradedDate = s.graded_at ? s.graded_at.split(' ')[0] : '';
            return gradedDate === today;
        }).length;
        document.getElementById('gradedTodayCount').textContent = gradedToday;
        
    } catch (error) {
        console.error('Error:', error);
    }
}


async function loadSubmissions() {
    showLoading('ungradedList');
    
    const subjectId = document.getElementById('subjectFilter').value;
    const statusFilter = document.getElementById('statusFilter').value;
    currentSort = document.getElementById('sortFilter').value;
    
    try {
        let action = 'getUngradedSubmissions';
        if (statusFilter === 'graded') {
            action = 'getGradedSubmissionsForProfessor';
        } else if (statusFilter === 'all') {
            action = 'getAllSubmissionsForProfessor';
        }
        
        let url = `${BASE_URL}/api/submissions-handler.php?action=${action}`;
        if (subjectId) url += `&subject_id=${subjectId}`;
        
        const data = await apiRequest(url);
        allSubmissions = data.submissions;
        sortAndDisplaySubmissions();
    } catch (error) {
        showError('ungradedList', 'Error loading submissions');
    }
}

function sortAndDisplaySubmissions() {
    const container = document.getElementById('ungradedList');
    const statusFilter = document.getElementById('statusFilter').value;
    let sorted = [...allSubmissions];
    
    if (currentSort === 'date_asc') {
        sorted.sort((a, b) => new Date(a.submitted_at) - new Date(b.submitted_at));
    } else if (currentSort === 'date_desc') {
        sorted.sort((a, b) => new Date(b.submitted_at) - new Date(a.submitted_at));
    } else if (currentSort === 'student') {
        sorted.sort((a, b) => a.username.localeCompare(b.username));
    }
    
    if (sorted.length === 0) {
        const emptyMessage = statusFilter === 'graded' 
            ? 'No graded submissions yet.' 
            : statusFilter === 'ungraded' 
            ? 'No pending submissions to grade.' 
            : 'No submissions found.';
        
        container.innerHTML = `
            <div style="text-align:center;padding:5rem 2rem;">
                <div style="font-size:7rem;opacity:0.3;color:var(--accent-color);">✓</div>
                <h2 style="margin-top:1rem;color:var(--primary-color);">All Caught Up!</h2>
                <p style="margin-top:0.5rem;color:var(--text-secondary);font-size:1.1rem;">${emptyMessage}</p>
            </div>
        `;
        return;
    }
    
    let html = '<div style="display:grid;gap:1.5rem;">';
    
    sorted.forEach(submission => {
        const submittedDate = new Date(submission.submitted_at);
        const dueDate = new Date(submission.due_date);
        const isLate = submittedDate > dueDate;
        const daysLate = isLate ? Math.ceil((submittedDate - dueDate) / (1000 * 60 * 60 * 24)) : 0;
        const isGraded = submission.grade !== null;
        
        html += `
            <div class="submission-card">
                <div style="display:grid;grid-template-columns:1fr auto;gap:2rem;align-items:start;">
                    <div>
                        <div style="display:flex;align-items:center;gap:1rem;margin-bottom:0.75rem;flex-wrap:wrap;">
                            <h3 style="margin:0;font-size:1.25rem;">${escapeHtml(submission.assignment_title)}</h3>
                            ${isGraded ? `<span class="badge badge-green">✓ Graded: ${parseFloat(submission.grade).toFixed(2)}/10</span>` : ''}
                            ${isLate ? `<span class="late-badge">⚠️ ${daysLate} Day${daysLate > 1 ? 's' : ''} Late</span>` : ''}
                            ${submission.file_uploaded == 1 ? '<span class="badge badge-green">📎 File</span>' : ''}
                        </div>
                        
                        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:1rem;margin-top:1rem;">
                            <div>
                                <p style="color:var(--text-secondary);font-size:0.85rem;font-weight:700;text-transform:uppercase;margin:0;">Student</p>
                                <p style="margin:0.25rem 0;font-weight:700;font-size:1.1rem;">${escapeHtml(submission.username)}</p>
                                <p style="margin:0;font-size:0.9rem;color:var(--text-light);">${escapeHtml(submission.email)}</p>
                            </div>
                            
                            <div>
                                <p style="color:var(--text-secondary);font-size:0.85rem;font-weight:700;text-transform:uppercase;margin:0;">Subject</p>
                                <p style="margin:0.25rem 0;font-weight:900;color:var(--primary-color);">${escapeHtml(submission.subject_title)}</p>
                                <p style="margin:0;font-size:0.85rem;color:var(--text-secondary);font-weight:700;">${escapeHtml(submission.subject_code || '')}</p>
                            </div>
                            
                            <div>
                                <p style="color:var(--text-secondary);font-size:0.85rem;font-weight:700;text-transform:uppercase;margin:0;">Submitted</p>
                                <p style="margin:0.25rem 0;font-weight:700;">${formatDate(submission.submitted_at)}</p>
                                <p style="margin:0;font-size:0.85rem;color:var(--text-light);">Due: ${formatDate(submission.due_date)}</p>
                            </div>
                            
                            ${isGraded ? `
                            <div>
                                <p style="color:var(--text-secondary);font-size:0.85rem;font-weight:700;text-transform:uppercase;margin:0;">Graded</p>
                                <p style="margin:0.25rem 0;font-weight:700;">${formatDate(submission.graded_at)}</p>
                            </div>
                            ` : ''}
                        </div>
                    </div>
                    
                    <div style="text-align:right;">
                        <button class="btn ${isGraded ? 'btn-secondary' : 'btn-primary'}" 
                                onclick="openGradeModal(${submission.id})" 
                                style="padding:1rem 2rem;font-size:1.1rem;">
                            ${isGraded ? 'View/Edit Grade' : 'Grade Now'}
                        </button>
                    </div>
                </div>
            </div>
        `;
    });
    
    html += '</div>';
    container.innerHTML = html;
}


async function openGradeModal(submissionId) {
    try {
        const data = await apiRequest(`${BASE_URL}/api/submissions-handler.php?action=getSubmission&id=${submissionId}`);
        const sub = data.submission;
        
        document.getElementById('submissionId').value = sub.id;
        document.getElementById('assignmentTitle').textContent = sub.assignment_title;
        document.getElementById('subjectTitle').textContent = sub.subject_title + ' (' + sub.subject_code + ')';
        document.getElementById('studentName').textContent = sub.student_name;
        document.getElementById('submittedAt').textContent = formatDate(sub.submitted_at);
        document.getElementById('dueDate').textContent = formatDate(sub.due_date);
        document.getElementById('fileUploaded').innerHTML = sub.file_uploaded == 1 
            ? '<span style="color:var(--accent-color);font-weight:700;">✓ Yes</span>'
            : '<span style="color:var(--text-secondary);">✗ No</span>';
        document.getElementById('submissionText').textContent = sub.submission_text;
        
        const submittedDate = new Date(sub.submitted_at);
        const dueDate = new Date(sub.due_date);
        const isLate = submittedDate > dueDate;
        
        document.getElementById('submissionStatus').innerHTML = isLate 
            ? '<span class="late-badge">Late Submission</span>'
            : '<span class="badge badge-green">On Time</span>';
        
        if (sub.grade !== null && sub.grade !== undefined) {
            document.getElementById('grade').value = parseFloat(sub.grade).toFixed(2);
            updateGradeBar();
        } else {
            document.getElementById('grade').value = '';
            document.getElementById('gradeBar').style.width = '0%';
            document.getElementById('gradeBar').textContent = '';
            document.getElementById('gradeDescription').textContent = '';
        }
        
        document.getElementById('feedback').value = sub.feedback || '';
        
        openModal('gradeModal');
    } catch (error) {
        console.error('Error loading submission:', error);
        showNotification('Error loading submission', 'error');
    }
}

function updateGradeBar() {
    const gradeInput = document.getElementById('grade');
    const grade = parseFloat(gradeInput.value) || 0;
    const percent = Math.min((grade / 10) * 100, 100);
    const bar = document.getElementById('gradeBar');
    const description = document.getElementById('gradeDescription');
    
    bar.style.width = percent + '%';
    bar.textContent = grade.toFixed(2) + '/10';
    
    const color = getGradeColor(grade);
    bar.style.background = color;
    
    const label = getGradeLabel(grade);
    const icons = {
        'Excellent': '🏆',
        'Good': '✨',
        'Average': '📊',
        'Needs Improvement': '📈'
    };
    
    description.textContent = label ? `${icons[label] || ''} ${label}` : '';
    description.style.color = color;
}

async function handleGrade(e) {
    e.preventDefault();
    
    const gradeValue = document.getElementById('grade').value;
    const grade = parseFloat(gradeValue);
    
    if (isNaN(grade) || grade < 0 || grade > 10) {
        showNotification('Grade must be between 0 and 10', 'error');
        return;
    }
    
    try {
        await handleFormSubmit(
            e.target,
            `${BASE_URL}/api/submissions-handler.php?action=gradeSubmission`,
            'gradeBtn',
            () => {
                showNotification('Grade submitted successfully! 🎉 Final grades updated automatically.', 'success');
                closeGradeModal();
                loadStatistics();
                loadSubmissions();
            }
        );
    } catch (error) {
        
    }
}

function closeGradeModal() {
    closeModal('gradeModal');
}