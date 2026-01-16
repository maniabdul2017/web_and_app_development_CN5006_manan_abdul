document.addEventListener('DOMContentLoaded', function() {
    loadTopics();
    loadGeneralAssignments();
});


async function loadTopics() {
    const container = document.getElementById('topicsList');
    
    try {
        const data = await apiRequest(`${BASE_URL}/api/topics-handler.php?action=getSubjectTopics&subject_id=${SUBJECT_ID}`);
        
        if (data.topics.length === 0) {
            const content = USER_ROLE === ROLE_PROFESSOR 
                ? '<button class="btn btn-primary" onclick="showCreateTopicModal()" style="margin-top:1rem;">Create First Topic</button>'
                : '';
            container.innerHTML = `
                <div style="text-align:center;padding:2rem;color:var(--text-secondary);">
                    <div style="font-size:3rem;opacity:0.3;">📚</div>
                    <p style="margin-top:0.5rem;">No topics created yet</p>
                    ${content}
                </div>
            `;
            return;
        }
        
        displayTopics(data.topics);
    } catch (error) {
        showError('topicsList', 'Error loading topics');
    }
}

async function loadGeneralAssignments() {
    const container = document.getElementById('generalAssignments');
    const countBadge = document.getElementById('generalCount');
    
    try {
        const data = await apiRequest(`${BASE_URL}/api/topics-handler.php?action=getGeneralAssignments&subject_id=${SUBJECT_ID}`);
        
        if (data.assignments.length > 0) {
            countBadge.textContent = data.assignments.length;
            displayAssignments(data.assignments, container, null);
        } else {
            countBadge.textContent = '0';
            const content = USER_ROLE === ROLE_PROFESSOR 
                ? '<button class="btn btn-secondary btn-small" onclick="showCreateAssignmentModal(null)" style="margin-top:0.5rem;">Add General Assignment</button>'
                : '';
            container.innerHTML = `
                <div style="text-align:center;padding:2rem;color:var(--text-secondary);">
                    <p>No general assignments yet</p>
                    ${content}
                </div>
            `;
        }
    } catch (error) {
        showError('generalAssignments', 'Error loading assignments');
    }
}
function showEditTopicModalFromData(button) {
    const id = button.getAttribute('data-topic-id');
    const title = button.getAttribute('data-topic-title');
    const description = button.getAttribute('data-topic-description');
    const content = button.getAttribute('data-topic-content');
    showEditTopicModal(id, title, description, content);
}
function displayTopics(topics) {
    const container = document.getElementById('topicsList');
    let html = '';
    
    topics.forEach((topic, index) => {
        const assignmentCount = topic.assignment_count || 0;
        const hasContent = topic.content && topic.content.trim().length > 0;
        const hasDescription = topic.description && topic.description.trim().length > 0;
        
        html += `
            <div class="card-3d" style="margin-bottom:1.5rem;overflow:hidden;">
                <div style="padding:1.5rem;border-bottom:3px solid var(--border-color);">
                    <div style="display:flex;align-items:start;gap:1rem;">
                        <div style="width:50px;height:50px;background:var(--primary-color);border:3px solid var(--border-color);display:flex;align-items:center;justify-content:center;font-weight:900;color:white;font-size:1.3rem;flex-shrink:0;">
                            ${topic.order_num || index + 1}
                        </div>
                        
                        <div style="flex:1;">
                            <h3 style="margin:0 0 0.5rem 0;font-size:1.4rem;font-weight:900;color:var(--text-primary);">${escapeHtml(topic.title)}</h3>
                            ${hasDescription ? `<p style="margin:0;color:var(--text-light);">${escapeHtml(topic.description)}</p>` : ''}
                        </div>
                        
                        ${USER_ROLE === ROLE_PROFESSOR ? `
                            <div style="display:flex;gap:0.5rem;flex-wrap:wrap;">
                                <button class="btn btn-secondary btn-small" 
                                    data-topic-id="${topic.id}"
                                    data-topic-title="${escapeHtml(topic.title)}"
                                    data-topic-description="${escapeHtml(topic.description || '')}"
                                    data-topic-content="${escapeHtml(topic.content || '')}"
                                    onclick="showEditTopicModalFromData(this)">Edit</button>
                                <button class="btn btn-secondary btn-small" onclick="showCreateAssignmentModal(${topic.id})">Add Assignment</button>
                                <button class="btn btn-secondary btn-small" onclick="deleteTopic(${topic.id})">Delete</button>
                            </div>
                        ` : ''}
                    </div>
                    
                    <div style="margin-top:1rem;">
                        <button class="btn btn-secondary" onclick="toggleTopicContent(${topic.id})" id="toggle-btn-${topic.id}">
                            View Content
                        </button>
                    </div>
                </div>
                
                <div id="topic-content-${topic.id}" style="display:none;"></div>
            </div>
        `;
    });
    
    container.innerHTML = html;
}
async function toggleTopicContent(topicId) {
    const contentDiv = document.getElementById(`topic-content-${topicId}`);
    const toggleBtn = document.getElementById(`toggle-btn-${topicId}`);
    
    if (contentDiv.style.display === 'none') {
        contentDiv.style.display = 'block';
        toggleBtn.textContent = 'Hide Content';
        
        if (!contentDiv.dataset.loaded) {
            await loadTopicContent(topicId);
            contentDiv.dataset.loaded = 'true';
        }
    } else {
        contentDiv.style.display = 'none';
        toggleBtn.textContent = 'View Content';
    }
}

async function loadTopicContent(topicId) {
    const container = document.getElementById(`topic-content-${topicId}`);
    container.innerHTML = '<div style="text-align:center;padding:1.5rem;"><div style="font-size:1.5rem;">⏳</div></div>';
    
    try {
        const data = await apiRequest(`${BASE_URL}/api/topics-handler.php?action=getTopicDetails&topic_id=${topicId}`);
        
        let html = '';
        
        if (data.topic.content && data.topic.content.trim().length > 0) {
            html += `
                <div style="padding:1.5rem;background:var(--bg-secondary);border-bottom:3px solid var(--border-color);">
                    <div style="background:var(--bg-card);padding:1.5rem;border:3px solid var(--border-color);border-left:5px solid var(--primary-color);white-space:pre-wrap;line-height:1.8;font-size:1rem;color:var(--text-primary);">
${escapeHtml(data.topic.content)}
                    </div>
                </div>
            `;
        }
        
        html += '<div style="padding:1.5rem;">';
        html += '<h4 style="margin:0 0 1rem 0;font-size:1rem;font-weight:900;text-transform:uppercase;letter-spacing:0.5px;color:var(--text-secondary);">📝 Assignments for this topic:</h4>';
        
        if (data.topic.assignments && data.topic.assignments.length > 0) {
            html += await generateAssignmentsHTML(data.topic.assignments);
        } else {
            const content = USER_ROLE === ROLE_PROFESSOR 
                ? `<button class="btn btn-secondary btn-small" onclick="showCreateAssignmentModal(${topicId})" style="margin-top:1rem;">Add First Assignment</button>`
                : '';
            html += `
                <div style="text-align:center;padding:2rem;color:var(--text-secondary);background:var(--bg-secondary);border:2px dashed var(--border-color);">
                    <p style="margin:0;">No assignments for this topic yet</p>
                    ${content}
                </div>
            `;
        }
        
        html += '</div>';
        container.innerHTML = html;
    } catch (error) {
        showError(`topic-content-${topicId}`, 'Error loading topic content');
    }
}


async function generateAssignmentsHTML(assignments) {
    if (USER_ROLE === ROLE_STUDENT) {
        try {
            const submissionsData = await apiRequest(`${BASE_URL}/api/submissions-handler.php?action=getStudentSubmissions`);
            
            const submissionMap = {};
            submissionsData.submissions.forEach(sub => {
                submissionMap[sub.assignment_id] = sub;
            });
            
            assignments = assignments.map(assignment => {
                const submission = submissionMap[assignment.id];
                return {
                    ...assignment,
                    submission: submission || null,
                    has_submission: !!submission,
                    is_graded: submission && submission.grade !== null
                };
            });
        } catch (error) {
            console.error('Error loading submissions:', error);
        }
    }
    
    let html = '<div style="display:grid;gap:1rem;">';
    
    assignments.forEach(assignment => {
        const isPastDue = isOverdue(assignment.due_date);
        const dueDateStr = formatDate(assignment.due_date);
        
        let statusBadge = '';
        let actionButtons = '';
        
        if (USER_ROLE === ROLE_STUDENT) {
            if (assignment.is_graded) {
                const grade = parseFloat(assignment.submission.grade);
                statusBadge = `<span style="color:var(--accent-color);font-weight:700;">Grade: ${grade.toFixed(2)}/10</span>`;
                actionButtons = `<button class="btn btn-secondary btn-small" onclick="window.location.href='${BASE_URL}/views/grades.php'">View Grade</button>`;
            } else if (assignment.has_submission) {
                statusBadge = '<span style="color:var(--primary-color);font-weight:700;">Submitted</span>';
                actionButtons = `<button class="btn btn-secondary btn-small" onclick="window.location.href='${BASE_URL}/views/assignments.php'">View Status</button>`;
            } else if (isPastDue) {
                statusBadge = '<span style="color:#dc3545;font-weight:700;">Overdue</span>';
                actionButtons = '<button class="btn btn-secondary btn-small" disabled>Overdue</button>';
            } else {
                statusBadge = '<span style="color:#ffc107;font-weight:700;">Pending</span>';
                actionButtons = `<button class="btn btn-primary btn-small" onclick="window.location.href='${BASE_URL}/views/assignments.php'">Submit</button>`;
            }
        } else if (USER_ROLE === ROLE_PROFESSOR) {
            const ungraded = (assignment.submission_count || 0) - (assignment.graded_count || 0);
            statusBadge = `<span style="color:var(--text-secondary);font-weight:700;">${assignment.submission_count || 0} Submissions</span>`;
            if (ungraded > 0) {
                statusBadge += ` • <span style="color:#ffc107;font-weight:700;">${ungraded} Ungraded</span>`;
            }
            
            actionButtons = `
    <div style="display:flex;gap:0.5rem;flex-wrap:wrap;">
        <button class="btn btn-secondary btn-small" 
            data-assignment-id="${assignment.id}"
            data-assignment-title="${escapeHtml(assignment.title)}"
            data-assignment-description="${escapeHtml(assignment.description)}"
            data-assignment-due-date="${assignment.due_date}"
            data-assignment-topic-id="${assignment.topic_id || ''}"
            onclick="showEditAssignmentModalFromData(this)">
            Edit
        </button>
        <button class="btn btn-primary btn-small" onclick="window.location.href='${BASE_URL}/views/grading.php?assignment=${assignment.id}'">
            Grade
        </button>
    </div>
`;
        }
        
        html += `
            <div style="padding:1rem;background:var(--bg-card);border:3px solid var(--border-color);transition:var(--transition);">
                <div style="display:flex;justify-content:space-between;align-items:center;gap:1rem;flex-wrap:wrap;">
                    <div style="flex:1;min-width:200px;">
                        <h5 style="margin:0 0 0.5rem 0;font-size:1.05rem;font-weight:700;color:var(--text-primary);">${escapeHtml(assignment.title)}</h5>
                        <p style="margin:0;color:var(--text-secondary);font-size:0.9rem;">
                            Due: ${dueDateStr}
                            ${statusBadge ? ' • ' + statusBadge : ''}
                        </p>
                    </div>
                    <div>
                        ${actionButtons}
                    </div>
                </div>
            </div>
        `;
    });
    
    html += '</div>';
    return html;
}
function showEditAssignmentModalFromData(button) {
    const id = button.getAttribute('data-assignment-id');
    const title = button.getAttribute('data-assignment-title');
    const description = button.getAttribute('data-assignment-description');
    const dueDate = button.getAttribute('data-assignment-due-date');
    const topicId = button.getAttribute('data-assignment-topic-id');
    
    showEditAssignmentModal(id, title, description, dueDate, topicId || null);
}
async function displayAssignments(assignments, container, topicId) {
    const html = await generateAssignmentsHTML(assignments);
    container.innerHTML = html;
}


function showCreateTopicModal() {
    openModal('createTopicModal');
    document.getElementById('createTopicForm').reset();
}

function closeCreateTopicModal() {
    closeModal('createTopicModal');
}

async function handleCreateTopic(e) {
    e.preventDefault();
    
    try {
        await handleFormSubmit(
            e.target,
            `${BASE_URL}/api/topics-handler.php?action=createTopic`,
            'createTopicBtn',
            () => {
                showNotification('Topic created successfully!', 'success');
                closeCreateTopicModal();
                loadTopics();
            }
        );
    } catch (error) {
        
    }
}

function showEditTopicModal(id, title, description, content) {
    document.getElementById('editTopicId').value = id;
    document.getElementById('editTopicTitle').value = title;
    document.getElementById('editTopicDescription').value = description;
    document.getElementById('editTopicContent').value = content || '';
    openModal('editTopicModal');
}

function closeEditTopicModal() {
    closeModal('editTopicModal');
}

async function handleEditTopic(e) {
    e.preventDefault();
    
    try {
        await handleFormSubmit(
            e.target,
            `${BASE_URL}/api/topics-handler.php?action=updateTopic`,
            'editTopicBtn',
            () => {
                showNotification('Topic updated successfully!', 'success');
                closeEditTopicModal();
                loadTopics();
            }
        );
    } catch (error) {
        
    }
}


async function showCreateAssignmentModal(topicId = null) {
    try {
        const data = await apiRequest(`${BASE_URL}/api/topics-handler.php?action=getSubjectTopics&subject_id=${SUBJECT_ID}`);
        
        const topicSelect = document.getElementById('assignmentTopicId');
        topicSelect.innerHTML = '<option value="">General Assignment (No Topic)</option>';
        
        if (data.topics.length > 0) {
            data.topics.forEach(topic => {
                const selected = topicId && topic.id == topicId ? 'selected' : '';
                topicSelect.innerHTML += `<option value="${topic.id}" ${selected}>${escapeHtml(topic.title)}</option>`;
            });
        }
    } catch (error) {
        console.error('Error loading topics:', error);
    }
    
    openModal('createAssignmentModal');
    document.getElementById('createAssignmentForm').reset();
    
    if (topicId) {
        document.getElementById('assignmentTopicId').value = topicId;
    }
}

function closeCreateAssignmentModal() {
    closeModal('createAssignmentModal');
}

async function handleCreateAssignment(e) {
    e.preventDefault();
    
    try {
        await handleFormSubmit(
            e.target,
            `${BASE_URL}/api/assignments-handler.php?action=createAssignment`,
            'createAssignmentBtn',
            () => {
                showNotification('Assignment created!', 'success');
                closeCreateAssignmentModal();
                loadTopics();
                loadGeneralAssignments();
            }
        );
    } catch (error) {
        
    }
}

async function showEditAssignmentModal(id, title, description, dueDate, topicId) {
    try {
        const data = await apiRequest(`${BASE_URL}/api/topics-handler.php?action=getSubjectTopics&subject_id=${SUBJECT_ID}`);
        
        const topicSelect = document.getElementById('editAssignmentTopicId');
        topicSelect.innerHTML = '<option value="">General Assignment (No Topic)</option>';
        
        if (data.topics.length > 0) {
            data.topics.forEach(topic => {
                const selected = topicId && topic.id == topicId ? 'selected' : '';
                topicSelect.innerHTML += `<option value="${topic.id}" ${selected}>${escapeHtml(topic.title)}</option>`;
            });
        }
    } catch (error) {
        console.error('Error loading topics:', error);
    }
    
    document.getElementById('editAssignmentId').value = id;
    document.getElementById('editAssignmentTitle').value = title;
    document.getElementById('editAssignmentDescription').value = description;
    
    const date = new Date(dueDate);
    const formatted = date.toISOString().slice(0, 16);
    document.getElementById('editAssignmentDueDate').value = formatted;
    
    openModal('editAssignmentModal');
}

function closeEditAssignmentModal() {
    closeModal('editAssignmentModal');
}

async function handleEditAssignment(e) {
    e.preventDefault();
    
    try {
        await handleFormSubmit(
            e.target,
            `${BASE_URL}/api/assignments-handler.php?action=updateAssignment`,
            'editAssignmentBtn',
            () => {
                showNotification('Assignment updated!', 'success');
                closeEditAssignmentModal();
                loadTopics();
                loadGeneralAssignments();
            }
        );
    } catch (error) {
    }
}