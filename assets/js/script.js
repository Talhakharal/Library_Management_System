// Library Management System JavaScript

document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Auto-hide alerts after 5 seconds
    setTimeout(function() {
        var alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
            var bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);

    // Confirm delete actions
    var deleteButtons = document.querySelectorAll('.btn-delete');
    deleteButtons.forEach(function(button) {
        button.addEventListener('click', function(e) {
            if (!confirm('Are you sure you want to delete this item?')) {
                e.preventDefault();
            }
        });
    });

    // Form validation
    var forms = document.querySelectorAll('.needs-validation');
    forms.forEach(function(form) {
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        });
    });

    // Search functionality
    var searchInputs = document.querySelectorAll('.search-input');
    searchInputs.forEach(function(input) {
        input.addEventListener('keyup', function() {
            var searchTerm = this.value.toLowerCase();
            var tableRows = document.querySelectorAll('tbody tr');
            
            tableRows.forEach(function(row) {
                var text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });
    });

    // Book availability check
    var bookSelects = document.querySelectorAll('select[name="book_id"]');
    bookSelects.forEach(function(select) {
        select.addEventListener('change', function() {
            var selectedOption = this.options[this.selectedIndex];
            var available = selectedOption.getAttribute('data-available');
            var quantity = selectedOption.getAttribute('data-quantity');
            
            var availabilityDiv = document.getElementById('availability-info');
            if (availabilityDiv) {
                if (available > 0) {
                    availabilityDiv.innerHTML = '<span class="badge bg-success">Available: ' + available + ' of ' + quantity + '</span>';
                } else {
                    availabilityDiv.innerHTML = '<span class="badge bg-danger">Not Available</span>';
                }
            }
        });
    });

    // Date picker initialization
    var dateInputs = document.querySelectorAll('input[type="date"]');
    dateInputs.forEach(function(input) {
        // Set max date to today
        var today = new Date().toISOString().split('T')[0];
        input.setAttribute('max', today);
        
        // Set default date to today if empty
        if (!input.value) {
            input.value = today;
        }
    });

    // Print functionality
    var printButtons = document.querySelectorAll('.btn-print');
    printButtons.forEach(function(button) {
        button.addEventListener('click', function() {
            window.print();
        });
    });

    // Export to CSV functionality
    var exportButtons = document.querySelectorAll('.btn-export');
    exportButtons.forEach(function(button) {
        button.addEventListener('click', function() {
            exportTableToCSV();
        });
    });

    // Smooth scrolling
    var anchorLinks = document.querySelectorAll('a[href^="#"]');
    anchorLinks.forEach(function(link) {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            var target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Loading state for forms
    var submitButtons = document.querySelectorAll('button[type="submit"]');
    submitButtons.forEach(function(button) {
        var form = button.closest('form');
        if (form) {
            form.addEventListener('submit', function() {
                button.disabled = true;
                button.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Processing...';
            });
        }
    });

    // Character counter for text areas
    var textareas = document.querySelectorAll('textarea[maxlength]');
    textareas.forEach(function(textarea) {
        var maxLength = parseInt(textarea.getAttribute('maxlength'));
        var counter = document.createElement('small');
        counter.className = 'form-text text-muted';
        counter.textContent = '0 / ' + maxLength + ' characters';
        
        textarea.parentNode.appendChild(counter);
        
        textarea.addEventListener('input', function() {
            var currentLength = this.value.length;
            counter.textContent = currentLength + ' / ' + maxLength + ' characters';
            
            if (currentLength >= maxLength * 0.9) {
                counter.classList.add('text-warning');
            } else {
                counter.classList.remove('text-warning');
            }
        });
    });

    // Initialize page with fade-in effect
    document.body.classList.add('fade-in');
});

// Export table to CSV function
function exportTableToCSV() {
    var table = document.querySelector('table');
    if (!table) return;
    
    var rows = table.querySelectorAll('tr');
    var csv = [];
    
    for (var i = 0; i < rows.length; i++) {
        var row = rows[i];
        var rowData = [];
        var cells = row.querySelectorAll('td, th');
        
        for (var j = 0; j < cells.length; j++) {
            var cell = cells[j];
            var text = cell.textContent.trim();
            
            // Remove action buttons and other non-data content
            if (cell.querySelector('.btn') || cell.querySelector('.dropdown')) {
                continue;
            }
            
            // Escape quotes and commas
            text = text.replace(/"/g, '""');
            if (text.includes(',') || text.includes('"')) {
                text = '"' + text + '"';
            }
            
            rowData.push(text);
        }
        
        if (rowData.length > 0) {
            csv.push(rowData.join(','));
        }
    }
    
    var csvContent = csv.join('\n');
    var blob = new Blob([csvContent], { type: 'text/csv' });
    var url = window.URL.createObjectURL(blob);
    var a = document.createElement('a');
    a.setAttribute('hidden', '');
    a.setAttribute('href', url);
    a.setAttribute('download', 'library_report_' + new Date().toISOString().split('T')[0] + '.csv');
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
}

// AJAX form submission (for future enhancements)
function submitFormAjax(form, successCallback, errorCallback) {
    var formData = new FormData(form);
    var xhr = new XMLHttpRequest();
    
    xhr.open('POST', form.action, true);
    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4) {
            if (xhr.status === 200) {
                try {
                    var response = JSON.parse(xhr.responseText);
                    if (response.success) {
                        successCallback(response);
                    } else {
                        errorCallback(response.message || 'An error occurred');
                    }
                } catch (e) {
                    errorCallback('Invalid server response');
                }
            } else {
                errorCallback('Request failed: ' + xhr.statusText);
            }
        }
    };
    
    xhr.send(formData);
}

// Utility functions
function formatCurrency(amount) {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD'
    }).format(amount);
}

function formatDate(dateString) {
    var options = { year: 'numeric', month: 'short', day: 'numeric' };
    return new Date(dateString).toLocaleDateString('en-US', options);
}

function debounce(func, wait) {
    var timeout;
    return function executedFunction(...args) {
        var later = function() {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Search functionality with debouncing
var searchInput = document.querySelector('.search-input');
if (searchInput) {
    var debouncedSearch = debounce(function(e) {
        var searchTerm = e.target.value.toLowerCase();
        var tableRows = document.querySelectorAll('tbody tr');
        
        tableRows.forEach(function(row) {
            var text = row.textContent.toLowerCase();
            row.style.display = text.includes(searchTerm) ? '' : 'none';
        });
    }, 300);
    
    searchInput.addEventListener('input', debouncedSearch);
}
