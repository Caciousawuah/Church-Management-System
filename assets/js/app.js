// ============================================================
// CHURCH MANAGEMENT SYSTEM — APP JAVASCRIPT
// ============================================================

document.addEventListener('DOMContentLoaded', function () {

    // ---- Sidebar mobile toggle ----
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.querySelector('.sidebar');
    const overlay = document.getElementById('sidebarOverlay');

    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('open');
            if (overlay) overlay.classList.toggle('show');
        });
    }

    if (overlay) {
        overlay.addEventListener('click', () => {
            sidebar?.classList.remove('open');
            overlay.classList.remove('show');
        });
    }

    // ---- Auto-dismiss flash alerts ----
    const alerts = document.querySelectorAll('.alert-cms[data-auto-dismiss]');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s ease';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        }, 4000);
    });

    // ---- Active nav link highlight ----
    const currentPath = window.location.pathname.replace(/\\/g, '/');
    document.querySelectorAll('.sidebar-nav .nav-link').forEach(link => {
        const href = (link.getAttribute('href') || '').replace(/\\/g, '/');
        if (href && currentPath.includes(href.split('/').pop().replace('.php', ''))) {
            link.classList.add('active');
        }
    });

    // ---- Confirm delete modals ----
    document.querySelectorAll('[data-confirm]').forEach(btn => {
        btn.addEventListener('click', function (e) {
            if (!confirm(this.dataset.confirm)) {
                e.preventDefault();
                e.stopPropagation();
            }
        });
    });

    // ---- Search filter for tables ----
    const searchInput = document.getElementById('tableSearch');
    if (searchInput) {
        searchInput.addEventListener('keyup', function () {
            const query = this.value.toLowerCase();
            const rows = document.querySelectorAll('#searchableTable tbody tr');
            rows.forEach(row => {
                row.style.display = row.textContent.toLowerCase().includes(query) ? '' : 'none';
            });
        });
    }

    // ---- Animate stat counters ----
    document.querySelectorAll('.stat-value[data-count]').forEach(el => {
        const target = parseInt(el.dataset.count, 10);
        if (isNaN(target)) return;
        let start = 0;
        const duration = 1200;
        const step = Math.ceil(target / (duration / 16));
        const timer = setInterval(() => {
            start += step;
            if (start >= target) {
                el.textContent = target.toLocaleString();
                clearInterval(timer);
            } else {
                el.textContent = start.toLocaleString();
            }
        }, 16);
    });

    // ---- Tooltip init (Bootstrap) ----
    if (typeof bootstrap !== 'undefined') {
        document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => {
            new bootstrap.Tooltip(el, { trigger: 'hover' });
        });
    }

    // ---- Photo preview for file inputs ----
    const photoInput = document.getElementById('photoInput');
    const photoPreview = document.getElementById('photoPreview');
    if (photoInput && photoPreview) {
        photoInput.addEventListener('change', function () {
            const file = this.files[0];
            if (file && file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = e => { photoPreview.src = e.target.result; };
                reader.readAsDataURL(file);
            }
        });
    }

    // ---- Form validation ----
    document.querySelectorAll('form[data-validate]').forEach(form => {
        form.addEventListener('submit', function (e) {
            let valid = true;
            this.querySelectorAll('[required]').forEach(field => {
                if (!field.value.trim()) {
                    field.style.borderColor = 'var(--danger)';
                    valid = false;
                } else {
                    field.style.borderColor = '';
                }
            });
            if (!valid) {
                e.preventDefault();
                showToast('Please fill in all required fields.', 'danger');
            }
        });
    });

    // ---- Date default to today ----
    document.querySelectorAll('input[type="date"][data-today]').forEach(inp => {
        if (!inp.value) {
            inp.value = new Date().toISOString().split('T')[0];
        }
    });

});

// ---- Toast notification ----
function showToast(message, type = 'info') {
    let container = document.getElementById('toastContainer');
    if (!container) {
        container = document.createElement('div');
        container.id = 'toastContainer';
        container.style.cssText = 'position:fixed;bottom:24px;right:24px;z-index:9999;display:flex;flex-direction:column;gap:10px;';
        document.body.appendChild(container);
    }

    const colors = {
        success: '#10b981',
        danger:  '#ef4444',
        warning: '#f59e0b',
        info:    '#3b82f6'
    };

    const toast = document.createElement('div');
    toast.style.cssText = `
        background: var(--bg-card);
        border: 1px solid ${colors[type] || colors.info}44;
        border-left: 3px solid ${colors[type] || colors.info};
        border-radius: 10px;
        padding: 12px 18px;
        color: var(--text-primary);
        font-size: 13.5px;
        font-family: var(--font-body);
        box-shadow: 0 8px 30px rgba(0,0,0,0.4);
        max-width: 320px;
        animation: slideIn 0.3s ease;
        display: flex; align-items: center; gap: 10px;
    `;

    const icons = { success: '✓', danger: '✕', warning: '⚠', info: 'ℹ' };
    toast.innerHTML = `<span style="color:${colors[type]};font-weight:700;">${icons[type] || 'ℹ'}</span> ${message}`;
    container.appendChild(toast);

    setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transition = 'opacity 0.4s';
        setTimeout(() => toast.remove(), 400);
    }, 3500);
}

// ---- Chart helpers ----
function createDoughnutChart(canvasId, labels, data, colors) {
    const ctx = document.getElementById(canvasId);
    if (!ctx || typeof Chart === 'undefined') return;
    return new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels,
            datasets: [{
                data,
                backgroundColor: colors || ['#4f46e5','#7c3aed','#10b981','#f59e0b','#ef4444'],
                borderWidth: 0,
                hoverOffset: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        color: '#a09ab8',
                        font: { size: 11 },
                        padding: 14,
                        boxWidth: 10,
                        borderRadius: 4
                    }
                }
            }
        }
    });
}

function createBarChart(canvasId, labels, datasets) {
    const ctx = document.getElementById(canvasId);
    if (!ctx || typeof Chart === 'undefined') return;
    return new Chart(ctx, {
        type: 'bar',
        data: { labels, datasets },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    labels: { color: '#a09ab8', font: { size: 11 } }
                }
            },
            scales: {
                x: {
                    grid: { color: 'rgba(255,255,255,0.05)' },
                    ticks: { color: '#a09ab8', font: { size: 11 } }
                },
                y: {
                    grid: { color: 'rgba(255,255,255,0.05)' },
                    ticks: { color: '#a09ab8', font: { size: 11 } },
                    beginAtZero: true
                }
            }
        }
    });
}
