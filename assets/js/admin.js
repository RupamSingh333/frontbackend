/* assets/js/admin.js */

$(document).ready(function() {
    // 1. DataTables standard configuration
    if ($.fn.DataTable) {
        $('.datatables-init').DataTable({
            responsive: true,
            order: [], // Disable initial order
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search records..."
            },
            drawCallback: function() {
                // Re-initialize switches/popovers if needed
            }
        });
    }

    // 2. Global Status Toggle Handler
    $(document).on('change', '.status-toggle', function() {
        const checkbox = $(this);
        const id = checkbox.data('id');
        const url = checkbox.data('url');
        const status = checkbox.is(':checked') ? 'active' : 'inactive';

        checkbox.prop('disabled', true);

        // Fetch CSRF token
        const csrfToken = $('input[name="csrf_token"]').val() || $('meta[name="csrf-token"]').attr('content') || '';

        $.ajax({
            url: url,
            type: 'POST',
            data: {
                id: id,
                status: status,
                csrf_token: csrfToken
            },
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    // Show small sweetalert toast toast
                    const Toast = Swal.mixin({
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 2000,
                        timerProgressBar: true
                    });
                    Toast.fire({
                        icon: 'success',
                        title: response.message
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: response.message
                    });
                    checkbox.prop('checked', !checkbox.is(':checked')); // revert
                }
                checkbox.prop('disabled', false);
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Failed to update record status.'
                });
                checkbox.prop('checked', !checkbox.is(':checked')); // revert
                checkbox.prop('disabled', false);
            }
        });
    });

    // 3. Bulk Checkbox Logic
    $(document).on('change', '#checkAll', function() {
        $('.bulk-select-item').prop('checked', $(this).is(':checked'));
        toggleBulkDeleteButton();
    });

    $(document).on('change', '.bulk-select-item', function() {
        if ($('.bulk-select-item:checked').length === $('.bulk-select-item').length) {
            $('#checkAll').prop('checked', true);
        } else {
            $('#checkAll').prop('checked', false);
        }
        toggleBulkDeleteButton();
    });

    function toggleBulkDeleteButton() {
        const checkedCount = $('.bulk-select-item:checked').length;
        if (checkedCount > 0) {
            $('#bulkDeleteBtn').removeClass('d-none').find('.checked-count').text(`(${checkedCount})`);
        } else {
            $('#bulkDeleteBtn').addClass('d-none');
        }
    }

    // 4. Bulk Delete Submission
    $(document).on('click', '#bulkDeleteBtn', function(e) {
        e.preventDefault();
        const btn = $(this);
        const url = btn.data('url');
        const ids = [];
        
        $('.bulk-select-item:checked').each(function() {
            ids.push($(this).val());
        });

        if (ids.length === 0) return;

        Swal.fire({
            title: 'Delete Selected?',
            text: `Are you sure you want to permanently delete these ${ids.length} selected records?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Yes, Delete All'
        }).then((result) => {
            if (result.isConfirmed) {
                const csrfToken = $('input[name="csrf_token"]').val() || '';
                
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: {
                        ids: ids,
                        csrf_token: csrfToken
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted',
                                text: response.message,
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => {
                                window.location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Failed',
                                text: response.message
                            });
                        }
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'An error occurred while deleting records.'
                        });
                    }
                });
            }
        });
    });

    // 5. Single Delete Action Handler
    $(document).on('click', '.delete-record-btn', function(e) {
        e.preventDefault();
        const btn = $(this);
        const url = btn.data('url');
        const id = btn.data('id');

        Swal.fire({
            title: 'Delete Record?',
            text: "This action cannot be undone. Do you want to delete this record?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Yes, Delete'
        }).then((result) => {
            if (result.isConfirmed) {
                const csrfToken = $('input[name="csrf_token"]').val() || '';
                
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: {
                        id: id,
                        csrf_token: csrfToken
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted',
                                text: response.message,
                                timer: 1200,
                                showConfirmButton: false
                            }).then(() => {
                                window.location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Failed',
                                text: response.message
                            });
                        }
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Failed to delete record.'
                        });
                    }
                });
            }
        });
    });

    // 6. Theme Toggle Logic
    const themeToggleBtn = $('#themeToggle');
    const themeToggleIcon = $('#themeToggleIcon');

    // Function to update icon based on theme
    function updateThemeIcon(theme) {
        if (theme === 'dark') {
            themeToggleIcon.removeClass('fa-moon').addClass('fa-sun');
        } else {
            themeToggleIcon.removeClass('fa-sun').addClass('fa-moon');
        }
    }

    // Initialize icon on page load
    const currentTheme = localStorage.getItem('theme') || 'light';
    updateThemeIcon(currentTheme);

    themeToggleBtn.on('click', function() {
        const theme = document.documentElement.getAttribute('data-theme') || 'light';
        const newTheme = theme === 'dark' ? 'light' : 'dark';
        
        document.documentElement.setAttribute('data-theme', newTheme);
        localStorage.setItem('theme', newTheme);
        updateThemeIcon(newTheme);
    });
});

/**
 * Centralized Media Manager Selector Hook
 */
let currentMediaInputTarget = null;
let currentMediaPreviewTarget = null;

function initMediaSelector(buttonSelector, inputSelector, previewSelector) {
    $(document).on('click', buttonSelector, function(e) {
        e.preventDefault();
        currentMediaInputTarget = $(inputSelector);
        currentMediaPreviewTarget = $(previewSelector);
        
        // Open Media Library Modal (this will be rendered inside the MediaManager)
        if ($('#mediaManagerModal').length === 0) {
            Swal.fire({
                icon: 'error',
                title: 'Media Manager Offline',
                text: 'The central media library utility is not loaded on this page.'
            });
            return;
        }
        
        // Show modal and reload media lists
        const modal = new bootstrap.Modal(document.getElementById('mediaManagerModal'));
        modal.show();
        loadMediaManagerFiles();
    });
}
