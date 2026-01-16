let allStudents = [];
let currentSubjectFilter = '';

document.addEventListener('DOMContentLoaded', function() {
    loadSubjects();
    loadStudents();
});


async function loadSubjects() {
    try {
        const data = await apiRequest(`${BASE_URL}/api/subjects-handler.php?action=getProfessorSubjects`);
        
        const select = document.getElementById('subjectFilter');
        select.innerHTML = '<option value="">All Subjects</option>';
        
        data.subjects.forEach(subject => {
            select.innerHTML += `<option value="${subject.id}">${escapeHtml(subject.code)} - ${escapeHtml(subject.title)}</option>`;
        });
        
        const urlParams = new URLSearchParams(window.location.search);
        const subjectId = urlParams.get('subject');
        if (subjectId) {
            select.value = subjectId;
        }
    } catch (error) {
        console.error('Error loading subjects:', error);
    }
}


async function loadStudents() {
    showLoading('studentsContent');
    currentSubjectFilter = document.getElementById('subjectFilter').value;
    
    try {
        let url = `${BASE_URL}/api/students-api-handler.php?action=getProfessorStudents`;
        if (currentSubjectFilter) {
            url += `&subject_id=${currentSubjectFilter}`;
        }
        
        const data = await apiRequest(url);
        allStudents = data.students;
        displayStudents(allStudents);
    } catch (error) {
        showError('studentsContent', 'Error loading students');
    }
}

function displayStudents(students) {
    const container = document.getElementById('studentsContent');
    
    if (students.length === 0) {
        const message = !currentSubjectFilter 
            ? 'Students will appear here when they enroll in your subjects'
            : '';
        showEmptyState('studentsContent', '👥', 'No students found', 
            message ? { text: message } : null
        );
        return;
    }
    
    let html = `
        <div class="card-3d" style="overflow-x:auto;">
            <table style="width:100%;border-collapse:collapse;">
                <thead style="background:var(--bg-secondary);">
                    <tr>
                        <th style="padding:1rem;border:3px solid var(--border-color);text-align:left;font-weight:900;text-transform:uppercase;font-size:0.85rem;letter-spacing:0.5px;">Student</th>
                        <th style="padding:1rem;border:3px solid var(--border-color);text-align:left;font-weight:900;text-transform:uppercase;font-size:0.85rem;letter-spacing:0.5px;">Email</th>
                        <th style="padding:1rem;border:3px solid var(--border-color);text-align:center;font-weight:900;text-transform:uppercase;font-size:0.85rem;letter-spacing:0.5px;">Subjects</th>
                        <th style="padding:1rem;border:3px solid var(--border-color);text-align:center;font-weight:900;text-transform:uppercase;font-size:0.85rem;letter-spacing:0.5px;">Submissions</th>
                        <th style="padding:1rem;border:3px solid var(--border-color);text-align:center;font-weight:900;text-transform:uppercase;font-size:0.85rem;letter-spacing:0.5px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
    `;
    
    students.forEach((student) => {
        html += `
            <tr style="border-bottom:2px solid var(--border-color);transition:var(--transition);" 
                onmouseover="this.style.background='var(--bg-secondary)'" 
                onmouseout="this.style.background=''">
                <td style="padding:1rem;border:3px solid var(--border-color);">
                    <div style="display:flex;align-items:center;gap:0.5rem;">
                        <div style="width:40px;height:40px;background:var(--primary-color);border:3px solid var(--border-color);display:flex;align-items:center;justify-content:center;font-weight:900;color:white;font-size:1.2rem;">
                            ${student.username.charAt(0).toUpperCase()}
                        </div>
                        <strong style="font-weight:700;">${escapeHtml(student.username)}</strong>
                    </div>
                </td>
                <td style="padding:1rem;border:3px solid var(--border-color);color:var(--text-secondary);">
                    ${escapeHtml(student.email)}
                </td>
                <td style="padding:1rem;border:3px solid var(--border-color);text-align:center;">
                    <span style="background:var(--primary-color);color:white;padding:0.25rem 0.75rem;font-weight:900;border:2px solid var(--border-color);">
                        ${student.enrolled_subjects || 0}
                    </span>
                </td>
                <td style="padding:1rem;border:3px solid var(--border-color);text-align:center;">
                    <span style="background:var(--secondary-color);color:white;padding:0.25rem 0.75rem;font-weight:900;border:2px solid var(--border-color);">
                        ${student.total_submissions || 0}
                    </span>
                </td>
                <td style="padding:1rem;border:3px solid var(--border-color);text-align:center;">
                    <button class="btn btn-primary btn-small" onclick="viewStudentDetails(${student.student_id})">
                        View Details
                    </button>
                </td>
            </tr>
        `;
    });
    
    html += `
                </tbody>
            </table>
        </div>
    `;
    
    container.innerHTML = html;
}


const handleSearch = debounce(function() {
    const keyword = document.getElementById('searchStudent').value.trim();
    
    if (keyword === '') {
        displayStudents(allStudents);
        return;
    }
    
    const filtered = filterBySearch(allStudents, keyword, ['username', 'email']);
    displayStudents(filtered);
}, 300);

function resetFilters() {
    document.getElementById('subjectFilter').value = '';
    document.getElementById('searchStudent').value = '';
    loadStudents();
}


async function viewStudentDetails(studentId) {
    openModal('studentDetailsModal');
    showLoading('studentDetailsContent');
    
    try {
        const data = await apiRequest(`${BASE_URL}/api/students-api-handler.php?action=getStudentDetails&student_id=${studentId}`);
        displayStudentDetails(data.details);
    } catch (error) {
        showError('studentDetailsContent', 'Error loading student details');
    }
}

function displayStudentDetails(details) {
    const student = details.student;
    const enrollments = details.enrollments;
    const submissions = details.recent_submissions;
    
    document.getElementById('studentModalTitle').textContent = `${student.username} - Details`;
    
    let html = `
        <!-- Student Info -->
        <div style="margin-bottom:2rem;padding:1.5rem;background:var(--bg-secondary);border:3px solid var(--border-color);">
            <div style="display:flex;align-items:center;gap:1rem;margin-bottom:1rem;">
                <div style="width:60px;height:60px;background:var(--primary-color);border:3px solid var(--border-color);display:flex;align-items:center;justify-content:center;font-weight:900;color:white;font-size:1.8rem;">
                    ${student.username.charAt(0).toUpperCase()}
                </div>
                <div>
                    <h3 style="margin:0;font-size:1.5rem;">${escapeHtml(student.username)}</h3>
                    <p style="margin:0.25rem 0 0 0;color:var(--text-secondary);">${escapeHtml(student.email)}</p>
                </div>
            </div>
            <p style="margin:0;color:var(--text-light);font-size:0.9rem;"><strong>Joined:</strong> ${formatDate(student.created_at, false)}</p>
        </div>
        
        <!-- Enrollments -->
        <h3 style="margin:0 0 1rem 0;font-weight:900;text-transform:uppercase;letter-spacing:0.5px;">📚 Enrolled Subjects</h3>
    `;
    
    if (enrollments.length > 0) {
        html += '<div style="display:grid;gap:1rem;margin-bottom:2rem;">';
        
        enrollments.forEach(enrollment => {
            const finalGrade = enrollment.final_grade ? parseFloat(enrollment.final_grade).toFixed(2) : null;
            const calcAvg = enrollment.calculated_average ? parseFloat(enrollment.calculated_average).toFixed(2) : null;
            
            const isAutoCalculated = finalGrade && calcAvg && Math.abs(finalGrade - calcAvg) < 0.01;
            const gradeSource = finalGrade ? (isAutoCalculated ? '🤖 Auto-calculated' : '✏️ Manual override') : 'Not graded';
            
            const gradeColor = finalGrade ? getGradeColor(finalGrade) : 'var(--text-secondary)';
            const calcColor = calcAvg ? getGradeColor(calcAvg) : 'var(--text-secondary)';
            
            const statusBadge = enrollment.status === 'completed' 
                ? '<span style="background:#28a745;color:white;padding:0.25rem 0.75rem;font-size:0.75rem;font-weight:700;border:2px solid var(--border-color);margin-left:0.5rem;">✓ COMPLETED</span>'
                : '<span style="background:#17a2b8;color:white;padding:0.25rem 0.75rem;font-size:0.75rem;font-weight:700;border:2px solid var(--border-color);margin-left:0.5rem;">● ACTIVE</span>';
            
            html += `
                <div style="padding:1rem;border:3px solid var(--border-color);background:var(--bg-card);">
                    <div style="display:flex;justify-content:space-between;align-items:start;flex-wrap:wrap;gap:1rem;">
                        <div style="flex:1;">
                            <h4 style="margin:0 0 0.5rem 0;font-weight:900;color:var(--primary-color);">
                                ${escapeHtml(enrollment.subject_code)}
                                ${statusBadge}
                            </h4>
                            <p style="margin:0 0 0.5rem 0;font-weight:700;">${escapeHtml(enrollment.subject_title)}</p>
                            <p style="margin:0;color:var(--text-light);font-size:0.9rem;">Enrolled: ${formatDate(enrollment.enrollment_date, false)}</p>
                        </div>
                        <div style="text-align:right;">
                            ${calcAvg ? `
                                <div style="margin-bottom:1rem;padding:0.75rem;background:var(--bg-secondary);border:2px solid var(--border-color);">
                                    <span style="font-size:0.75rem;text-transform:uppercase;color:var(--text-secondary);display:block;">🤖 Calculated Average</span>
                                    <div style="font-size:1.2rem;font-weight:900;color:${calcColor};margin-top:0.25rem;">
                                        ${calcAvg}
                                    </div>
                                </div>
                            ` : ''}
                            
                            <div style="margin-bottom:0.5rem;padding:0.75rem;background:${isAutoCalculated ? 'var(--bg-secondary)' : '#fff3cd'};border:2px solid ${isAutoCalculated ? 'var(--border-color)' : '#ffc107'};">
                                <span style="font-size:0.75rem;text-transform:uppercase;color:var(--text-secondary);display:block;">
                                    ${isAutoCalculated ? '✓' : '✏️'} Final Grade
                                </span>
                                <div style="font-size:1.5rem;font-weight:900;color:${gradeColor};margin-top:0.25rem;">
                                    ${finalGrade || 'N/A'}
                                </div>
                                <div style="font-size:0.7rem;color:var(--text-secondary);margin-top:0.25rem;">
                                    ${gradeSource}
                                </div>
                            </div>
                            
                            <div style="display:flex;gap:0.5rem;flex-wrap:wrap;">
                                ${enrollment.status === 'active' ? `
                                    <button class="btn btn-secondary btn-small" onclick="showUpdateGradeModal(${enrollment.enrollment_id}, '${escapeHtml(student.username)}', '${escapeHtml(enrollment.subject_title)}', ${finalGrade || 'null'}, ${calcAvg || 'null'})">
                                        ${finalGrade ? 'Override' : 'Set'} Grade
                                    </button>
                                ` : `
                                    <button class="btn btn-secondary btn-small" onclick="showUpdateGradeModal(${enrollment.enrollment_id}, '${escapeHtml(student.username)}', '${escapeHtml(enrollment.subject_title)}', ${finalGrade || 'null'}, ${calcAvg || 'null'})">
                                        View/Edit Grade
                                    </button>
                                `}
                                ${calcAvg && !isAutoCalculated ? `
                                    <button class="btn btn-primary btn-small" onclick="recalculateGrade(${student.id}, ${enrollment.subject_id})">
                                        ↻ Recalc
                                    </button>
                                ` : ''}
                            </div>
                        </div>
                    </div>
                    <div style="margin-top:1rem;display:flex;gap:1rem;flex-wrap:wrap;">
                        <span style="background:var(--secondary-color);color:white;padding:0.25rem 0.75rem;font-size:0.8rem;font-weight:700;border:2px solid var(--border-color);">
                            ${enrollment.total_assignments} Assignments
                        </span>
                        <span style="background:var(--primary-color);color:white;padding:0.25rem 0.75rem;font-size:0.8rem;font-weight:700;border:2px solid var(--border-color);">
                            ${enrollment.submitted_assignments} Submitted
                        </span>
                        <span style="background:var(--accent-color);color:white;padding:0.25rem 0.75rem;font-size:0.8rem;font-weight:700;border:2px solid var(--border-color);">
                            ${enrollment.graded_assignments} Graded
                        </span>
                    </div>
                </div>
            `;
        });
        
        html += '</div>';
    } else {
        html += '<p style="color:var(--text-secondary);margin-bottom:2rem;">No enrollments found</p>';
    }
    
    html += '<h3 style="margin:0 0 1rem 0;font-weight:900;text-transform:uppercase;letter-spacing:0.5px;">📝 Recent Submissions</h3>';
    
    if (submissions.length > 0) {
        html += '<div style="display:grid;gap:1rem;">';
        
        submissions.forEach(submission => {
            const grade = submission.grade ? parseFloat(submission.grade).toFixed(2) : 'Not graded';
            const gradeColor = submission.grade ? getGradeColor(submission.grade) : 'var(--text-secondary)';
            
            html += `
                <div style="padding:1rem;border:2px solid var(--border-color);background:var(--bg-secondary);">
                    <div style="display:flex;justify-content:space-between;align-items:start;gap:1rem;flex-wrap:wrap;">
                        <div style="flex:1;">
                            <p style="margin:0 0 0.25rem 0;font-weight:700;">${escapeHtml(submission.assignment_title)}</p>
                            <p style="margin:0;color:var(--text-secondary);font-size:0.9rem;">${escapeHtml(submission.subject_code)} - ${escapeHtml(submission.subject_title)}</p>
                            <p style="margin:0.25rem 0 0 0;color:var(--text-light);font-size:0.85rem;">Submitted: ${formatDate(submission.submitted_at)}</p>
                        </div>
                        <div style="text-align:right;">
                            <div style="font-weight:900;font-size:1.2rem;color:${gradeColor};">
                                ${grade}
                            </div>
                        </div>
                    </div>
                </div>
            `;
        });
        
        html += '</div>';
    } else {
        html += '<p style="color:var(--text-secondary);">No submissions yet</p>';
    }
    
    document.getElementById('studentDetailsContent').innerHTML = html;
}

function closeStudentDetailsModal() {
    closeModal('studentDetailsModal');
}


async function recalculateGrade(studentId, subjectId) {
    if (!confirm('Recalculate final grade based on current assignment averages?\n\nThis will replace any manual override with the auto-calculated average.')) {
        return;
    }
    
    try {
        const formData = new FormData();
        formData.append('student_id', studentId);
        formData.append('subject_id', subjectId);
        
        const data = await apiRequest(`${BASE_URL}/api/students-api-handler.php?action=recalculateFinalGrade`, {
            method: 'POST',
            body: formData
        });
        
        showNotification(`✓ Grade recalculated: ${data.final_grade}/10 (now auto-calculated)`, 'success');
        
        const modal = document.getElementById('studentDetailsModal');
        if (modal.style.display === 'block') {
            viewStudentDetails(studentId);
        }
        loadStudents();
    } catch (error) {
    }
}


function showUpdateGradeModal(enrollmentId, studentName, subjectName, currentGrade, calcAvg) {
    document.getElementById('gradeEnrollmentId').value = enrollmentId;
    document.getElementById('gradeStudentName').textContent = studentName;
    document.getElementById('gradeSubjectName').textContent = subjectName;
    document.getElementById('gradeCurrentGrade').textContent = currentGrade ? currentGrade : 'N/A';
    document.getElementById('gradeCalcAverage').textContent = calcAvg ? calcAvg : 'N/A';
    
    const calcAvgRow = document.getElementById('calcAverageRow');
    calcAvgRow.style.display = calcAvg ? 'block' : 'none';
    
    document.getElementById('finalGrade').value = currentGrade || '';
    document.getElementById('markCompleted').checked = false;
    openModal('updateGradeModal');
}

function closeUpdateGradeModal() {
    closeModal('updateGradeModal');
}

async function handleUpdateGrade(e) {
    e.preventDefault();
    
    const formData = new FormData(e.target);
    formData.set('mark_completed', document.getElementById('markCompleted').checked ? '1' : '0');
    
    try {
        await handleFormSubmit(
            e.target,
            `${BASE_URL}/api/students-api-handler.php?action=updateFinalGrade`,
            'updateGradeBtn',
            () => {
                showNotification('✏️ Grade updated successfully (Manual override)', 'success');
                closeUpdateGradeModal();
                closeStudentDetailsModal();
                loadStudents();
            }
        );
    } catch (error) {
    }
}