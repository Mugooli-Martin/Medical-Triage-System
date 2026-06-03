// assets/js/main.js
// Musana Triage System — Global Utilities
 
/**
 * Show a Bootstrap toast notification.
 * @param {string} message
 * @param {string} type  'success'|'danger'|'warning'|'info'
 */
function showToast(message, type = 'info') {
    const container = document.getElementById('toastContainer');
    if (!container) return;
 
    const id   = 'toast_' + Date.now();
    const html = `
        <div id="${id}" class="toast align-items-center text-bg-${type} border-0 show"
             role="alert" aria-live="assertive">
            <div class="d-flex">
                <div class="toast-body">${message}</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto"
                        data-bs-dismiss="toast"></button>
            </div>
        </div>`;
    container.insertAdjacentHTML('beforeend', html);
    setTimeout(() => document.getElementById(id)?.remove(), 4000);
}
 
/**
 * Generic AJAX POST helper — returns parsed JSON or throws.
 */
async function postJSON(url, formData) {
    const res = await fetch(url, { method: 'POST', body: formData });
    if (!res.ok) throw new Error('HTTP ' + res.status);
    return res.json();
}
 
/**
 * Format a MySQL datetime string to local time.
 */
function formatTime(dtStr) {
    if (!dtStr) return '—';
    return new Date(dtStr).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
}
 
/**
 * Return Bootstrap colour class for a priority level.
 */
function priorityClass(level) {
    const map = { Emergency: 'danger', Priority: 'warning', Queue: 'success' };
    return map[level] || 'secondary';
}
 
// Highlight active nav link based on current URL
document.addEventListener('DOMContentLoaded', () => {
    const path = window.location.pathname;
    document.querySelectorAll('.nav-link').forEach(link => {
        if (link.getAttribute('href') && path.includes(link.getAttribute('href'))) {
            link.classList.add('active');
        }
    });
});

 
