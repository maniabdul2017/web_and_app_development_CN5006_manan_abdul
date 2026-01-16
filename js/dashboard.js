document.addEventListener('DOMContentLoaded', function() {
    if (USER_ROLE === ROLE_STUDENT) {
        loadStudentDashboard();
    } else if (USER_ROLE === ROLE_PROFESSOR) {
        loadProfessorDashboard();
    }
});


async function loadStudentDashboard() {
    loadStudentStats();
    loadRecentSubmissions();
    loadUpcomingDeadlines();
}

async function loadStudentStats() {
    try {
        const subjectsData = await apiRequest(`${BASE_URL}/api/subjects-handler.php?action=getStudentSubjects`);
        document.getElementById('enrolledSubjects').textContent = subjectsData.subjects.length;
        
        const assignmentsData = await apiRequest(`${BASE_URL}/api/assignments-handler.php?action=getStudentAssignments`);
        const assignments = assignmentsData.assignments;
        document.getElementById('totalAssignments').textContent = assignments.length;
        
        const pending = assignments.filter(a => a.status === 'pending' || a.status === 'overdue').length;
        document.getElementById('pendingAssignments').textContent = pending;
        
    } catch (error) {
        console.error('Error loading student stats:', error);
        document.getElementById('enrolledSubjects').textContent = '-';
        document.getElementById('totalAssignments').textContent = '-';
        document.getElementById('pendingAssignments').textContent = '-';
    }
}

async function loadRecentSubmissions() {
    const container = document.getElementById('recentSubmissions');
    
    try {
        const data = await apiRequest(`${BASE_URL}/api/submissions-handler.php?action=getStudentSubmissions`);
        
        if (data.submissions.length > 0) {
            const recent = data.submissions.slice(0, 5);
            let html = '<div style="max-height:300px;overflow-y:auto;">';
            
            recent.forEach(submission => {
                const grade = submission.grade ? parseFloat(submission.grade).toFixed(2) : 'Pending';
                const gradeClass = submission.grade 
                    ? getGradeBadgeClass(submission.grade)
                    : 'secondary';
                
                html += `
                    <div class="submission-item">
                        <div style="display:flex;justify-content:space-between;align-items:start;gap:1rem;">
                            <div style="flex:1;">
                                <strong style="display:block;margin-bottom:0.25rem;">${escapeHtml(submission.assignment_title)}</strong>
                                <small style="color:var(--text-secondary);">${escapeHtml(submission.subject_code)} - ${escapeHtml(submission.subject_title)}</small>
                                <div style="margin-top:0.25rem;">
                                    <small style="color:var(--text-light);">Submitted: ${formatDate(submission.submitted_at)}</small>
                                </div>
                            </div>
                            <span class="badge badge-${gradeClass}">${grade}</span>
                        </div>
                    </div>
                `;
            });
            
            html += '</div>';
            container.innerHTML = html;
        } else {
            showEmptyState('recentSubmissions', '📋', 'No submissions yet');
        }
    } catch (error) {
        console.error('Error:', error);
        showError('recentSubmissions', 'Error loading submissions');
    }
}

async function loadUpcomingDeadlines() {
    const container = document.getElementById('upcomingDeadlines');
    
    try {
        const data = await apiRequest(`${BASE_URL}/api/assignments-handler.php?action=getStudentAssignments`);
        
        if (data.assignments.length > 0) {
            const pending = data.assignments
                .filter(a => !a.submitted)
                .sort((a, b) => new Date(a.due_date) - new Date(b.due_date))
                .slice(0, 5);
            
            if (pending.length > 0) {
                let html = '<div style="max-height:300px;overflow-y:auto;">';
                
                pending.forEach(assignment => {
                    const urgency = getDeadlineUrgency(assignment.due_date);
                    
                    html += `
                        <div class="deadline-item">
                            <div style="display:flex;justify-content:space-between;align-items:start;gap:1rem;">
                                <div style="flex:1;">
                                    <strong style="display:block;margin-bottom:0.25rem;">${escapeHtml(assignment.title)}</strong>
                                    <small style="color:var(--text-secondary);">${escapeHtml(assignment.subject_title)}</small>
                                    <div style="margin-top:0.25rem;">
                                        <small style="color:var(--text-light);">Due: ${formatDate(assignment.due_date)}</small>
                                    </div>
                                </div>
                                <span class="badge badge-${urgency.class}">${urgency.text}</span>
                            </div>
                        </div>
                    `;
                });
                
                html += '</div>';
                container.innerHTML = html;
            } else {
                showEmptyState('upcomingDeadlines', '✅', 'All caught up!');
            }
        } else {
            showEmptyState('upcomingDeadlines', '📅', 'No upcoming deadlines');
        }
    } catch (error) {
        console.error('Error:', error);
        showError('upcomingDeadlines', 'Error loading deadlines');
    }
}


async function loadProfessorDashboard() {
    loadProfessorStats();
    loadRecentUngraded();
}

async function loadProfessorStats() {
    try {
        const subjectsData = await apiRequest(`${BASE_URL}/api/subjects-handler.php?action=getProfessorSubjects`);
        document.getElementById('totalSubjects').textContent = subjectsData.subjects.length;
        
        const studentsData = await apiRequest(`${BASE_URL}/api/students-api-handler.php?action=getProfessorStudents`);
        const uniqueStudents = new Set(studentsData.students.map(s => s.student_id));
        document.getElementById('totalStudents').textContent = uniqueStudents.size;
        
        const ungradedData = await apiRequest(`${BASE_URL}/api/submissions-handler.php?action=getUngradedSubmissions`);
        document.getElementById('pendingGrading').textContent = ungradedData.submissions.length;
        
        const gradedData = await apiRequest(`${BASE_URL}/api/submissions-handler.php?action=getGradedSubmissionsForProfessor`);
        document.getElementById('totalGraded').textContent = gradedData.submissions.length;
        
    } catch (error) {
        console.error('Error loading professor stats:', error);
        document.getElementById('totalSubjects').textContent = '-';
        document.getElementById('totalStudents').textContent = '-';
        document.getElementById('pendingGrading').textContent = '-';
        document.getElementById('totalGraded').textContent = '-';
    }
}

async function loadRecentUngraded() {
    const container = document.getElementById('recentUngraded');
    
    try {
        const data = await apiRequest(`${BASE_URL}/api/submissions-handler.php?action=getUngradedSubmissions`);
        
        if (data.submissions.length > 0) {
            const recent = data.submissions.slice(0, 5);
            let html = '<div style="max-height:300px;overflow-y:auto;">';
            
            recent.forEach(submission => {
                const submittedDate = new Date(submission.submitted_at);
                const daysAgo = Math.floor((new Date() - submittedDate) / (1000 * 60 * 60 * 24));
                
                html += `
                    <div class="submission-item" onclick="window.location.href='${BASE_URL}/views/grading.php?submission=${submission.id}'" style="cursor:pointer;">
                        <div style="display:flex;justify-content:space-between;align-items:start;gap:1rem;">
                            <div style="flex:1;">
                                <strong style="display:block;margin-bottom:0.25rem;">${escapeHtml(submission.assignment_title)}</strong>
                                <small style="color:var(--text-secondary);">${escapeHtml(submission.username)} - ${escapeHtml(submission.subject_code)}</small>
                                <div style="margin-top:0.25rem;">
                                    <small style="color:var(--text-light);">Submitted ${daysAgo === 0 ? 'today' : daysAgo + ' days ago'}</small>
                                </div>
                            </div>
                            <span class="badge badge-warning">Pending</span>
                        </div>
                    </div>
                `;
            });
            
            html += '</div>';
            html += `<a href="${BASE_URL}/views/grading.php" class="btn btn-primary" style="margin-top:1rem;width:100%;">Grade All Submissions</a>`;
            container.innerHTML = html;
        } else {
            showEmptyState('recentUngraded', '✅', 'No submissions to grade!');
        }
    } catch (error) {
        console.error('Error:', error);
        showError('recentUngraded', 'Error loading submissions');
    }
}