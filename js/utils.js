/**
 * Escape HTML to prevent XSS attacks
 */
function escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}


function formatDate(dateString, includeTime = true) {
    const date = new Date(dateString);
    const options = { 
        year: 'numeric', 
        month: 'short', 
        day: 'numeric'
    };
    
    if (includeTime) {
        options.hour = '2-digit';
        options.minute = '2-digit';
    }
    
    return date.toLocaleDateString('en-US', options);
}

function getDaysUntil(dateString) {
    const date = new Date(dateString);
    const now = new Date();
    return Math.ceil((date - now) / (1000 * 60 * 60 * 24));
}

function isOverdue(dateString) {
    return new Date(dateString) < new Date();
}


function showLoading(containerId) {
    const container = document.getElementById(containerId);
    if (!container) return;
    
    container.innerHTML = `
        <div style="text-align:center;padding:3rem;">
            <div style="font-size:3rem;opacity:0.5;">⏳</div>
            <p style="color:var(--text-secondary);margin-top:1rem;">Loading...</p>
        </div>
    `;
}

function showEmptyState(containerId, icon, message, actionButton = null) {
    const container = document.getElementById(containerId);
    if (!container) return;
    
    let html = `
        <div style="text-align:center;padding:4rem 2rem;">
            <div style="font-size:6rem;opacity:0.3;">${icon}</div>
            <p style="margin-top:1rem;font-size:1.2rem;color:var(--text-secondary);">${message}</p>
    `;
    
    if (actionButton) {
        html += `<button class="btn btn-primary" onclick="${actionButton.action}" style="margin-top:1.5rem;">${actionButton.text}</button>`;
    }
    
    html += '</div>';
    container.innerHTML = html;
}


function showError(containerId, message = 'Error loading data') {
    const container = document.getElementById(containerId);
    if (!container) return;
    
    container.innerHTML = `
        <div style="padding:1.5rem;background:#dc3545;color:white;border:3px solid var(--border-color);text-align:center;">
            <strong>⚠️ ${escapeHtml(message)}</strong>
        </div>
    `;
}


function showNotification(message, type = 'info') {
    const alertDiv = document.getElementById('alertMessage');
    if (!alertDiv) {
        console.warn('Alert container not found');
        return;
    }
    
    const colors = {
        success: 'var(--accent-color)',
        error: '#dc3545',
        warning: '#ffc107',
        info: 'var(--primary-color)'
    };
    
    const bgColor = colors[type] || colors.info;
    
    alertDiv.innerHTML = `
        <div style="background:${bgColor};color:white;border:3px solid var(--border-color);box-shadow:var(--shadow-brutal);margin-bottom:2rem;padding:1.5rem;font-weight:900;animation:slideDown 0.3s ease;">
            ${escapeHtml(message)}
        </div>
    `;
    
    setTimeout(() => {
        alertDiv.innerHTML = '';
    }, 5000);
}




async function apiRequest(url, options = {}) {
    try {
        const response = await fetch(url, options);
        const data = await response.json();
        
        if (!data.success) {
            throw new Error(data.message || 'Request failed');
        }
        
        return data;
    } catch (error) {
        console.error('API Error:', error);
        throw error;
    }
}


async function handleFormSubmit(formElement, url, buttonId, onSuccess) {
    const btn = document.getElementById(buttonId);
    const originalText = btn.textContent;
    
    btn.disabled = true;
    btn.textContent = 'Processing...';
    
    try {
        const formData = new FormData(formElement);
        const data = await apiRequest(url, {
            method: 'POST',
            body: formData
        });
        
        if (onSuccess) {
            await onSuccess(data);
        }
        
        showNotification('Success!', 'success');
        return data;
        
    } catch (error) {
        showNotification(error.message || 'An error occurred', 'error');
        throw error;
        
    } finally {
        btn.disabled = false;
        btn.textContent = originalText;
    }
}


function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.style.display = 'block';
    }
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.style.display = 'none';
    }
}


function initModalCloseOnOutsideClick() {
    window.addEventListener('click', (event) => {
        if (event.target.classList.contains('modal')) {
            event.target.style.display = 'none';
        }
    });
}


function getGradeColor(grade) {
    grade = parseFloat(grade);
    if (grade >= 9) return 'var(--accent-color)';
    if (grade >= 7) return '#28a745';
    if (grade >= 5) return '#ffc107';
    return '#dc3545';
}


function getGradeLabel(grade) {
    grade = parseFloat(grade);
    if (grade >= 9) return 'Excellent';
    if (grade >= 7) return 'Good';
    if (grade >= 5) return 'Average';
    if (grade > 0) return 'Needs Improvement';
    return 'Not Graded';
}

function getGradeBadgeClass(grade) {
    grade = parseFloat(grade);
    if (grade >= 7) return 'badge-success';
    if (grade >= 5) return 'badge-warning';
    return 'badge-danger';
}


function getDeadlineUrgency(dueDate) {
    const daysUntil = getDaysUntil(dueDate);
    const overdue = isOverdue(dueDate);
    
    if (overdue) {
        return {
            class: 'danger',
            text: `Overdue by ${Math.abs(daysUntil)} days`
        };
    }
    
    if (daysUntil === 0) {
        return {
            class: 'warning',
            text: 'Due today!'
        };
    }
    
    if (daysUntil <= 3) {
        return {
            class: 'warning',
            text: `${daysUntil} days left`
        };
    }
    
    return {
        class: 'success',
        text: `${daysUntil} days left`
    };
}


function debounce(func, delay = 300) {
    let timeout;
    return function(...args) {
        clearTimeout(timeout);
        timeout = setTimeout(() => func.apply(this, args), delay);
    };
}

function filterBySearch(items, searchTerm, fields) {
    const term = searchTerm.toLowerCase().trim();
    if (!term) return items;
    
    return items.filter(item => {
        return fields.some(field => {
            const value = item[field];
            return value && value.toString().toLowerCase().includes(term);
        });
    });
}


if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initModalCloseOnOutsideClick);
} else {
    initModalCloseOnOutsideClick();
}


if (!document.querySelector('#utils-animations')) {
    const style = document.createElement('style');
    style.id = 'utils-animations';
    style.textContent = `
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    `;
    document.head.appendChild(style);
}

