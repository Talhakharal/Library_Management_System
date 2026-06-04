/* =============================================================
   Library Management System - Custom JavaScript
   ============================================================= */

document.addEventListener('DOMContentLoaded', function () {
    // Toggle the sidebar on small screens.
    var toggle = document.getElementById('sidebarToggle');
    var sidebar = document.getElementById('sidebar');
    if (toggle && sidebar) {
        toggle.addEventListener('click', function () {
            sidebar.classList.toggle('show');
        });
    }

    // Confirm before any delete action.
    document.querySelectorAll('.btn-delete').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            if (!confirm('Are you sure you want to delete this record? This action cannot be undone.')) {
                e.preventDefault();
            }
        });
    });

    // Auto-dismiss alert messages after 4 seconds.
    document.querySelectorAll('.alert-auto-dismiss').forEach(function (alert) {
        setTimeout(function () {
            alert.classList.remove('show');
        }, 4000);
    });
});
