/**
 * WorldLink Admin Dashboard JavaScript
 */

document.addEventListener('DOMContentLoaded', function() {
    
    // Auto-hide alerts after 5 seconds
    document.querySelectorAll('.alert:not(.alert-permanent)').forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s ease';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        }, 5000);
    });
    
    // Confirm delete actions
    document.querySelectorAll('[data-confirm]').forEach(el => {
        el.addEventListener('click', function(e) {
            const message = this.dataset.confirm || 'Are you sure?';
            if (!confirm(message)) {
                e.preventDefault();
            }
        });
    });
    
    // Data table search
    const tableSearch = document.getElementById('tableSearch');
    if (tableSearch) {
        tableSearch.addEventListener('input', function() {
            const term = this.value.toLowerCase();
            const table = document.querySelector(this.dataset.target);
            if (!table) return;
            
            table.querySelectorAll('tbody tr').forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(term) ? '' : 'none';
            });
        });
    }
    
    // Print functionality
    document.querySelectorAll('[data-print]').forEach(btn => {
        btn.addEventListener('click', () => window.print());
    });
    
    // Form validation
    document.querySelectorAll('form[data-validate]').forEach(form => {
        form.addEventListener('submit', function(e) {
            let valid = true;
            this.querySelectorAll('[required]').forEach(field => {
                if (!field.value.trim()) {
                    valid = false;
                    field.classList.add('is-invalid');
                } else {
                    field.classList.remove('is-invalid');
                }
            });
            if (!valid) e.preventDefault();
        });
    });
    
    // Bulk actions
    const bulkSelect = document.getElementById('bulkSelect');
    if (bulkSelect) {
        bulkSelect.addEventListener('change', function() {
            document.querySelectorAll('.row-select').forEach(cb => {
                cb.checked = this.checked;
            });
        });
    }
    
    // Real-time clock
    const clockEl = document.getElementById('liveClock');
    if (clockEl) {
        setInterval(() => {
            clockEl.textContent = new Date().toLocaleTimeString();
        }, 1000);
    }
    
    // Sidebar toggle for mobile
    const sidebarToggle = document.getElementById('sidebarToggle');
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', () => {
            document.querySelector('.admin-sidebar').classList.toggle('show');
        });
    }
    
    // Chart.js defaults
    if (typeof Chart !== 'undefined') {
        Chart.defaults.font.family = "'Inter', sans-serif";
        Chart.defaults.color = '#6C757D';
        
        // Responsive charts
        const chartContainers = document.querySelectorAll('canvas');
        chartContainers.forEach(canvas => {
            canvas.style.maxHeight = '400px';
        });
    }
    
    // Notification badge polling
    function updateNotificationBadge() {
        fetch(`${window.location.origin}/api/notifications.php?unread=1`)
            .then(r => r.json())
            .then(data => {
                if (data.success && data.notifications) {
                    const badge = document.querySelector('.notification-badge');
                    if (badge) {
                        badge.textContent = data.notifications.length;
                        badge.style.display = data.notifications.length > 0 ? 'block' : 'none';
                    }
                }
            })
            .catch(() => {});
    }
    
    // Poll every 60 seconds
    setInterval(updateNotificationBadge, 60000);
    
    // Smooth page transitions
    document.querySelectorAll('a[href^="<?php echo SITE_URL; ?>"]').forEach(link => {
        link.addEventListener('click', function(e) {
            if (!this.target && !this.href.includes('#') && !this.hasAttribute('data-no-transition')) {
                document.body.style.opacity = '0.7';
                document.body.style.transition = 'opacity 0.2s ease';
            }
        });
    });
    
    // Restore opacity on page load
    window.addEventListener('pageshow', () => {
        document.body.style.opacity = '1';
    });
});

// Export functions for global use
window.WLAdmin = {
    confirmAction: (message) => confirm(message || 'Are you sure?'),
    showToast: (message, type = 'success') => {
        const toast = document.createElement('div');
        toast.className = `alert alert-${type} position-fixed`;
        toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; border-radius: 12px; padding: 12px 20px; box-shadow: 0 8px 30px rgba(0,0,0,0.15);';
        toast.textContent = message;
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 3000);
    }
};
