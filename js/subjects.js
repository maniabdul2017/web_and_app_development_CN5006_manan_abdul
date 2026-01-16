let allSubjects = [];

document.addEventListener('DOMContentLoaded', function() {
    if (USER_ROLE === ROLE_STUDENT) {
        loadEnrolledSubjects();
    } else if (USER_ROLE === ROLE_PROFESSOR) {
        loadProfessorSubjects();
    }
});


async function loadEnrolledSubjects() {
    showLoading('subjectsContent');
    
    try {
        const data = await apiRequest(`${BASE_URL}/api/subjects-handler.php?action=getStudentSubjects`);
        
        if (data.subjects.length > 0) {
            let html = '';
            data.subjects.forEach((subject, index) => {
                const gradeDisplay = subject.final_grade 
                    ? `<span style="background:var(--accent-color);color:white;padding:0.5rem 1rem;font-weight:900;border:3px solid var(--border-color);">${subject.final_grade}/10</span>`
                    : '<span style="color:var(--text-secondary);">In Progress</span>';
                
                html += `
                    <div class="dashboard-card card-3d animate-fade-in-delay-${index % 6}">
                        <div class="card-icon">
                            <img src="${BASE_URL}/pictures/books.svg" alt="book">
                        </div>
                        <div style="display:flex;justify-content:space-between;align-items:start;margin-bottom:1rem;flex-wrap:wrap;gap:0.5rem;">
                            <div style="flex:1;min-width:150px;">
                                <h3>${escapeHtml(subject.title)}</h3>
                                <p style="color:var(--text-secondary);font-weight:700;margin:0.5rem 0;">${escapeHtml(subject.code)}</p>
                            </div>
                            ${gradeDisplay}
                        </div>
                        <p style="color:var(--text-light);margin-bottom:0.5rem;"><strong>Professor:</strong> ${escapeHtml(subject.professor_name || 'N/A')}</p>
                        <p style="color:var(--text-light);margin-bottom:1rem;"><strong>Enrolled:</strong> ${formatDate(subject.enrollment_date, false)}</p>
                        <button class="btn btn-primary btn-small" onclick="viewTopics(${subject.id})" style="width:100%;">View Topics & Assignments</button>
                    </div>
                `;
            });
            document.getElementById('subjectsContent').innerHTML = html;
        } else {
            showEmptyState('subjectsContent', '📚', "You're not enrolled in any subjects yet", {
                text: 'Browse Subjects',
                action: 'showBrowseModal()'
            });
        }
    } catch (error) {
        showError('subjectsContent', 'Error loading subjects');
    }
}

function showBrowseModal() {
    openModal('browseModal');
    loadAllSubjects();
}

function closeBrowseModal() {
    closeModal('browseModal');
    document.getElementById('searchSubjects').value = '';
}

async function loadAllSubjects() {
    const container = document.getElementById('allSubjects');
    container.innerHTML = '<div class="modal-loading"><div class="spinner">⏳</div><p>Loading subjects...</p></div>';
    
    try {
        const data = await apiRequest(`${BASE_URL}/api/subjects-handler.php?action=getAllSubjects`);
        allSubjects = data.subjects;
        displaySubjects(allSubjects);
    } catch (error) {
        container.innerHTML = '<div class="modal-empty-state"><div class="empty-icon">📚</div><p>No subjects available</p></div>';
    }
}

function displaySubjects(subjects) {
    const container = document.getElementById('allSubjects');
    
    if (subjects.length === 0) {
        container.innerHTML = '<div class="modal-empty-state"><div class="empty-icon">🔍</div><p>No subjects found</p></div>';
        return;
    }
    
    let html = '<div class="modal-list">';
    subjects.forEach(subject => {
        html += `
            <div class="modal-list-item">
                <div style="display:flex;justify-content:space-between;align-items:start;gap:1rem;flex-wrap:wrap;">
                    <div style="flex:1;min-width:200px;">
                        <h4 style="margin:0 0 0.5rem 0;font-weight:900;color:var(--primary-color);">${escapeHtml(subject.title)}</h4>
                        <p style="margin:0.25rem 0;color:var(--text-secondary);font-weight:700;">${escapeHtml(subject.code)}</p>
                        <p style="margin:0.5rem 0;color:var(--text-light);">${escapeHtml(subject.description || 'No description')}</p>
                        ${subject.professor_name ? `<p style="margin:0.5rem 0;font-weight:700;"><strong>Professor:</strong> ${escapeHtml(subject.professor_name)}</p>` : ''}
                    </div>
                    <button class="btn btn-primary btn-small" onclick="enrollInSubject(${subject.id}, '${escapeHtml(subject.title)}')">
                        Enroll
                    </button>
                </div>
            </div>
        `;
    });
    html += '</div>';
    container.innerHTML = html;
}

const handleSearch = debounce(function(event) {
    const keyword = event.target.value.trim();
    
    if (keyword === '') {
        displaySubjects(allSubjects);
        return;
    }
    
    const filtered = filterBySearch(allSubjects, keyword, ['title', 'code', 'description', 'professor_name']);
    displaySubjects(filtered);
}, 300);

async function enrollInSubject(subjectId, title) {
    if (!confirm(`Enroll in "${title}"?`)) return;
    
    try {
        const formData = new FormData();
        formData.append('subject_id', subjectId);
        
        await apiRequest(`${BASE_URL}/api/subjects-handler.php?action=enrollInSubject`, {
            method: 'POST',
            body: formData
        });
        
        showNotification('Successfully enrolled!', 'success');
        closeBrowseModal();
        loadEnrolledSubjects();
    } catch (error) {
        
    }
}


async function loadProfessorSubjects() {
    showLoading('subjectsContent');
    
    try {
        const data = await apiRequest(`${BASE_URL}/api/subjects-handler.php?action=getProfessorSubjects`);
        
        if (data.subjects.length > 0) {
            let html = '';
            data.subjects.forEach((subject, index) => {
                html += `
                    <div class="dashboard-card card-3d animate-fade-in-delay-${index % 6}">
                        <div class="card-icon">
                            <img src="${BASE_URL}/pictures/books.svg" alt="book">
                        </div>
                        <h3>${escapeHtml(subject.title)}</h3>
                        <p style="color:var(--text-secondary);font-weight:700;margin:0.5rem 0;">${escapeHtml(subject.code)}</p>
                        <p style="color:var(--text-light);margin-bottom:1rem;min-height:3rem;">${escapeHtml(subject.description || 'No description')}</p>
                        <div style="margin-bottom:1rem;">
                            <span style="background:var(--primary-color);color:white;padding:0.5rem 1rem;font-weight:900;border:3px solid var(--border-color);">
                                ${subject.enrolled_count || 0} Students
                            </span>
                        </div>
                        <div style="display:flex;flex-direction:column;gap:0.5rem;">
                            <button class="btn btn-primary btn-small" onclick="viewTopics(${subject.id})" style="width:100%;">View Topics</button>
                            <div style="display:flex;gap:0.5rem;">
                                <button class="btn btn-secondary btn-small" onclick="showEditModal(${subject.id}, '${escapeHtml(subject.title)}', '${escapeHtml(subject.code)}', '${escapeHtml(subject.description || '')}')" style="flex:1;">Edit</button>
                                <button class="btn btn-secondary btn-small" onclick="viewStudents(${subject.id}, '${escapeHtml(subject.title)}')" style="flex:1;">Students</button>
                            </div>
                        </div>
                    </div>
                `;
            });
            document.getElementById('subjectsContent').innerHTML = html;
        } else {
            showEmptyState('subjectsContent', '📚', 'No classes created yet', {
                text: 'Create Your First Class',
                action: 'showCreateModal()'
            });
        }
    } catch (error) {
        showError('subjectsContent', 'Error loading classes');
    }
}

function showCreateModal() {
    openModal('createModal');
    document.getElementById('createSubjectForm').reset();
}

function closeCreateModal() {
    closeModal('createModal');
}

async function handleCreateSubject(e) {
    e.preventDefault();
    
    try {
        await handleFormSubmit(
            e.target,
            `${BASE_URL}/api/subjects-handler.php?action=createSubject`,
            'createBtn',
            () => {
                showNotification('Subject created successfully!', 'success');
                closeCreateModal();
                loadProfessorSubjects();
            }
        );
    } catch (error) {
        
    }
}

function showEditModal(id, title, code, description) {
    document.getElementById('editSubjectId').value = id;
    document.getElementById('editTitle').value = title;
    document.getElementById('editCode').value = code;
    document.getElementById('editDescription').value = description;
    openModal('editModal');
}

function closeEditModal() {
    closeModal('editModal');
}

async function handleEditSubject(e) {
    e.preventDefault();
    
    try {
        await handleFormSubmit(
            e.target,
            `${BASE_URL}/api/subjects-handler.php?action=updateSubject`,
            'editBtn',
            () => {
                showNotification('Subject updated successfully!', 'success');
                closeEditModal();
                loadProfessorSubjects();
            }
        );
    } catch (error) {
    }
}

function viewStudents(subjectId, title) {
    window.location.href = `${BASE_URL}/views/students.php?subject=${subjectId}`;
}

function viewTopics(subjectId) {
    window.location.href = `${BASE_URL}/views/topics.php?subject=${subjectId}`;
}