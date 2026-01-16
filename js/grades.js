let allSubjects = [];

document.addEventListener('DOMContentLoaded', function() {
    loadStatistics();
    loadSubjectGrades();
    loadGradedAssignments();
});


async function loadStatistics() {
    try {
        const statsData = await apiRequest(`${BASE_URL}/api/submissions-handler.php?action=getStudentStatistics`);
        const stats = statsData.statistics;
        
        document.getElementById('totalAssignments').textContent = stats.total_submissions || 0;
        document.getElementById('gradedCount').textContent = `${stats.graded_submissions || 0} Graded`;
        document.getElementById('pendingCount').textContent = `${stats.pending_grade || 0} Pending`;
        
        const subjectsData = await apiRequest(`${BASE_URL}/api/subjects-handler.php?action=getStudentSubjects`);
        const activeCount = subjectsData.subjects.filter(s => s.status === 'active').length;
        document.getElementById('enrolledCount').textContent = activeCount;
        
    } catch (error) {
        console.error('Error loading statistics:', error);
    }
}


async function loadSubjectGrades() {
    showLoading('subjectGrades');
    
    try {
        const data = await apiRequest(`${BASE_URL}/api/subjects-handler.php?action=getStudentSubjects`);
        
        if (data.subjects.length > 0) {
            allSubjects = data.subjects;
            filterSubjects();
        } else {
            showEmptyState('subjectGrades', '📚', 'No enrolled subjects yet', {
                text: 'Browse Subjects',
                action: `window.location.href='${BASE_URL}/views/subjects.php'`
            });
        }
    } catch (error) {
        showError('subjectGrades', 'Error loading subject grades');
    }
}

function filterSubjects() {
    const container = document.getElementById('subjectGrades');
    const filter = document.getElementById('statusFilter').value;
    
    let filtered = allSubjects;
    if (filter === 'active') {
        filtered = allSubjects.filter(s => s.status === 'active');
    } else if (filter === 'completed') {
        filtered = allSubjects.filter(s => s.status === 'completed');
    }
    
    if (filtered.length === 0) {
        container.innerHTML = '<div style="text-align:center;padding:2rem;color:var(--text-secondary);">No subjects found with this filter</div>';
        return;
    }
    
    let html = '';
    
    filtered.forEach(subject => {
        const hasGrade = subject.final_grade !== null;
        const grade = hasGrade ? parseFloat(subject.final_grade) : 0;
        const gradePercent = hasGrade ? (grade / 10) * 100 : 0;
        
        const gradeColor = getGradeColor(grade);
        const gradeLabel = getGradeLabel(grade);
        
        const statusBadge = subject.status === 'completed' 
            ? '<span class="badge badge-green">✓ COMPLETED</span>'
            : '<span class="badge badge-yellow">● ACTIVE</span>';
        
        html += `
            <div class="subject-grade-card">
                <div style="display:flex;justify-content:space-between;align-items:start;gap:2rem;flex-wrap:wrap;">
                    <div style="flex:1;min-width:250px;">
                        <div style="display:flex;align-items:center;gap:0.5rem;margin-bottom:0.5rem;">
                            <h3 style="margin:0;font-size:1.3rem;">${escapeHtml(subject.title)}</h3>
                            ${statusBadge}
                        </div>
                        <p style="color:var(--primary-color);font-weight:900;margin:0.25rem 0;font-size:1.1rem;">${escapeHtml(subject.code)}</p>
                        <p style="color:var(--text-light);font-size:0.9rem;margin:0.5rem 0;">
                            <strong>Professor:</strong> ${escapeHtml(subject.professor_name || 'N/A')}
                        </p>
                        <p style="color:var(--text-light);font-size:0.9rem;">
                            <strong>Enrolled:</strong> ${formatDate(subject.enrollment_date, false)}
                        </p>
                    </div>
                    
                    <div style="text-align:center;">
                        <div class="grade-circle" style="background:${gradeColor};color:white;border-color:${gradeColor};">
                            ${hasGrade ? grade.toFixed(1) : 'N/A'}
                        </div>
                        <p style="margin-top:0.5rem;font-weight:700;color:${gradeColor};">
                            ${gradeLabel}
                        </p>
                    </div>
                </div>
                
                ${hasGrade ? `
                <div class="grade-progress-container" style="margin-top:1.5rem;">
                    <div class="grade-progress-bar" style="width:${gradePercent}%;background:${gradeColor};">
                        ${grade.toFixed(1)}/10
                    </div>
                </div>
                ` : `
                <div style="margin-top:1.5rem;padding:1rem;background:var(--bg-secondary);border:2px solid var(--border-color);text-align:center;color:var(--text-secondary);">
                    No final grade assigned yet
                </div>
                `}
                
                <div style="margin-top:1rem;">
                    <a href="${BASE_URL}/views/topics.php?subject=${subject.id}" class="btn btn-secondary btn-small">
                        View Assignments
                    </a>
                </div>
            </div>
        `;
    });
    
    container.innerHTML = html;
}


async function loadGradedAssignments() {
    const container = document.getElementById('gradedAssignments');
    
    try {
        const data = await apiRequest(`${BASE_URL}/api/submissions-handler.php?action=getGradedSubmissions`);
        
        if (data.submissions.length > 0) {
            let html = '<table class="assignments-table"><thead><tr>';
            html += '<th>Assignment</th>';
            html += '<th>Subject</th>';
            html += '<th>Submitted</th>';
            html += '<th>Grade</th>';
            html += '<th>Actions</th>';
            html += '</tr></thead><tbody>';
            
            data.submissions.slice(0, 10).forEach(submission => {
                const grade = parseFloat(submission.grade);
                const gradeColor = getGradeColor(grade);
                
                html += `
    <tr>
        <td><strong>${escapeHtml(submission.assignment_title)}</strong></td>
        <td>
            <div><strong>${escapeHtml(submission.subject_title)}</strong></div>
            <small style="color:var(--text-secondary);">${escapeHtml(submission.subject_code)}</small>
        </td>
        <td><small>${formatDate(submission.submitted_at)}</small></td>
        <td>
            <span class="grade-badge" style="background:${gradeColor};">
                ${grade.toFixed(1)}/10
            </span>
        </td>
        <td>
            <button class="btn btn-secondary btn-small" onclick="viewGradeDetails(${submission.id})">
                View Details
            </button>
        </td>
    </tr>
`;
            });
            
            html += '</tbody></table>';
            
            if (data.submissions.length > 10) {
                html += '<div style="text-align:center;margin-top:1.5rem;">';
                html += `<a href="${BASE_URL}/views/assignments.php" class="btn btn-primary">View All Assignments</a>`;
                html += '</div>';
            }
            
            container.innerHTML = html;
        } else {
            showEmptyState('gradedAssignments', '📋', 'No graded assignments yet', {
                text: 'View All Assignments',
                action: `window.location.href='${BASE_URL}/views/assignments.php'`
            });
        }
    } catch (error) {
        showError('gradedAssignments', 'Error loading assignments');
    }
}


async function viewGradeDetails(submissionId) {
    try {
        const data = await apiRequest(`${BASE_URL}/api/submissions-handler.php?action=getSubmission&id=${submissionId}`);
        const sub = data.submission;
        const grade = parseFloat(sub.grade);
        const gradePercent = (grade / 10) * 100;
        
        const gradeColor = getGradeColor(grade);
        
        let html = `
            <div style="margin-bottom:2rem;">
                <h3 style="font-size:1.5rem;margin-bottom:0.5rem;">${escapeHtml(sub.assignment_title)}</h3>
                <p style="color:var(--text-secondary);font-weight:700;">${escapeHtml(sub.subject_title)} (${escapeHtml(sub.subject_code)})</p>
            </div>
            
            <div class="info-grid">
                <div class="info-card">
                    <div class="info-row">
                        <strong>Submitted:</strong>
                        <span>${formatDate(sub.submitted_at)}</span>
                    </div>
                    <div class="info-row">
                        <strong>Graded:</strong>
                        <span>${sub.graded_at ? formatDate(sub.graded_at) : 'Not graded yet'}</span>
                    </div>
                    <div class="info-row">
                        <strong>File Attached:</strong>
                        <span>${sub.file_uploaded == 1 ? '✓ Yes' : '✗ No'}</span>
                    </div>
                </div>
                
                <div class="info-card" style="text-align:center;display:flex;flex-direction:column;justify-content:center;">
                    <div class="grade-circle" style="background:${gradeColor};color:white;border-color:${gradeColor};margin:0 auto;">
                        ${grade.toFixed(1)}
                    </div>
                    <div class="grade-progress-container" style="margin-top:1rem;">
                        <div class="grade-progress-bar" style="width:${gradePercent}%;background:${gradeColor};">
                            ${grade.toFixed(1)}/10
                        </div>
                    </div>
                </div>
            </div>
            
            <div style="margin:2rem 0;">
                <h3 style="margin-bottom:1rem;">Your Submission:</h3>
                <div class="submission-text">
                    ${escapeHtml(sub.submission_text)}
                </div>
            </div>
        `;
        
        if (sub.feedback) {
            html += `
                <div style="margin-top:2rem;">
                    <h3 style="margin-bottom:1rem;display:flex;align-items:center;gap:0.5rem;">
                        <img src="${BASE_URL}/pictures/messages.svg" alt="feedback" style="height:20px;">
                        Professor's Feedback
                    </h3>
                    <div style="padding:1.5rem;background:var(--accent-color);color:white;border:3px solid var(--border-color);line-height:1.6;">
                        ${escapeHtml(sub.feedback)}
                    </div>
                </div>
            `;
        } else {
            html += `
                <div style="margin-top:2rem;padding:1rem;background:var(--bg-secondary);border:2px solid var(--border-color);text-align:center;color:var(--text-secondary);">
                    No feedback provided
                </div>
            `;
        }
        
        document.getElementById('gradeDetails').innerHTML = html;
        openModal('gradeModal');
    } catch (error) {
        showNotification('Error loading grade details', 'error');
    }
}

function closeGradeModal() {
    closeModal('gradeModal');
}