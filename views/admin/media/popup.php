<?php
// views/admin/media/popup.php
?>
<!-- Central Media Manager Modal -->
<div class="modal fade" id="mediaManagerModal" tabindex="-1" aria-labelledby="mediaManagerModalLabel" aria-hidden="true" style="z-index: 1060;">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
            <div class="modal-header border-bottom px-4">
                <h5 class="modal-title fw-bold text-dark" id="mediaManagerModalLabel"><i class="fas fa-images text-primary me-2"></i>Media Library</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body p-0">
                <!-- Tabs headers -->
                <ul class="nav nav-tabs px-4 pt-3 bg-light" id="mediaTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active fw-medium px-4" id="library-tab" data-bs-toggle="tab" data-bs-target="#library-pane" type="button" role="tab" aria-controls="library-pane" aria-selected="true">
                            <i class="fas fa-photo-film me-2"></i>Media Gallery
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-medium px-4" id="upload-tab" data-bs-toggle="tab" data-bs-target="#upload-pane" type="button" role="tab" aria-controls="upload-pane" aria-selected="false">
                            <i class="fas fa-cloud-arrow-up me-2"></i>Upload File
                        </button>
                    </li>
                </ul>

                <!-- Tabs panes -->
                <div class="tab-content" id="mediaTabContent">
                    
                    <!-- Media Library Gallery Tab -->
                    <div class="tab-pane fade show active p-4" id="library-pane" role="tabpanel" aria-labelledby="library-tab" tabindex="0">
                        <div class="row mb-3">
                            <div class="col-md-6 mb-2 mb-md-0">
                                <div class="input-group" style="border-radius: 8px; border: 1px solid var(--border-color); background: #fff;">
                                    <span class="input-group-text bg-transparent border-0"><i class="fas fa-search text-muted"></i></span>
                                    <input type="text" id="mediaSearch" class="form-control border-0 bg-transparent ps-0" placeholder="Search files...">
                                </div>
                            </div>
                            <div class="col-md-6 d-flex justify-content-md-end align-items-center">
                                <button type="button" class="btn btn-outline-secondary btn-sm px-3 rounded-2" id="reloadMediaBtn">
                                    <i class="fas fa-sync-alt me-1"></i> Refresh List
                                </button>
                            </div>
                        </div>

                        <div class="row">
                            <!-- Files list grid -->
                            <div class="col-lg-9 col-md-8 border-end" style="max-height: 480px; overflow-y: auto;">
                                <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 g-3" id="mediaGrid">
                                    <!-- Dynamic content -->
                                    <div class="col-12 text-center py-5">
                                        <div class="spinner-border text-primary" role="status">
                                            <span class="visually-hidden">Loading...</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Image details side panel -->
                            <div class="col-lg-3 col-md-4 p-3 bg-light" id="mediaDetailsPanel" style="max-height: 480px; overflow-y: auto;">
                                <div class="text-center text-muted py-5" id="noMediaSelectedMsg">
                                    <i class="far fa-image d-block fs-1 mb-3"></i>
                                    <span>Select an image to view details</span>
                                </div>
                                <div class="d-none" id="mediaSelectedDetails">
                                    <h6 class="fw-bold mb-3 text-dark">File Information</h6>
                                    <div class="text-center mb-3">
                                        <img id="detailsPreview" src="" alt="Preview" class="img-fluid rounded shadow-sm" style="max-height: 140px; object-fit: contain;">
                                    </div>
                                    <div class="mb-3 small">
                                        <span class="d-block text-muted">Filename:</span>
                                        <span class="fw-medium text-dark word-break" id="detailsFilename">img.png</span>
                                    </div>
                                    <div class="mb-3 small">
                                        <span class="d-block text-muted">Destination Folder:</span>
                                        <span class="fw-medium text-dark text-capitalize" id="detailsFolder">gallery</span>
                                    </div>
                                    <div class="mb-3 small">
                                        <span class="d-block text-muted">File Size:</span>
                                        <span class="fw-medium text-dark" id="detailsSize">120 KB</span>
                                    </div>
                                    <hr>
                                    <div class="d-grid gap-2">
                                        <button type="button" class="btn btn-primary btn-sm py-2" id="insertSelectedMediaBtn">
                                            <i class="fas fa-check me-1"></i> Choose Image
                                        </button>
                                        <button type="button" class="btn btn-outline-danger btn-sm py-2" id="deleteSelectedMediaBtn">
                                            <i class="fas fa-trash-can me-1"></i> Delete Permanent
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Upload tab pane -->
                    <div class="tab-pane fade p-5" id="upload-pane" role="tabpanel" aria-labelledby="upload-tab" tabindex="0">
                        <div class="max-width-500 mx-auto">
                            <form id="mediaUploadForm" action="<?= BASE_URL ?>admin/media/upload" method="POST" enctype="multipart/form-data">
                                <?= csrf_field() ?>
                                <div class="mb-4 text-center">
                                    <i class="fas fa-cloud-arrow-up text-primary display-4 mb-3"></i>
                                    <h5 class="fw-semibold">Upload Image Files</h5>
                                    <p class="text-muted small">Max file size: 5MB. Formats: JPG, PNG, WEBP, GIF, SVG</p>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label text-muted small fw-medium">Upload Directory Location</label>
                                    <select class="form-select px-3 py-2 rounded-3" name="module" style="border-color: var(--border-color);">
                                        <option value="gallery" selected>Gallery (General)</option>
                                        <option value="banners">Banners Module</option>
                                        <option value="blogs">Blogs Module</option>
                                        <option value="products">Products Module</option>
                                        <option value="pages">Pages Module</option>
                                        <option value="team">Team Members Module</option>
                                        <option value="settings">Website Settings</option>
                                    </select>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label text-muted small fw-medium">Choose File</label>
                                    <input class="form-control px-3 py-2" type="file" name="file" accept="image/*" required style="border-radius: 8px; border-color: var(--border-color);">
                                </div>

                                <button type="submit" class="btn btn-primary w-100 py-2 rounded-3 border-0 bg-primary-gradient">
                                    <span class="spinner-border spinner-border-sm d-none me-2" role="status" aria-hidden="true"></span>
                                    <i class="fas fa-arrow-up-from-bracket me-2"></i>Upload File
                                </button>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
            <div class="modal-footer border-top px-4 py-3 bg-light" style="border-bottom-left-radius: 16px; border-bottom-right-radius: 16px;">
                <button type="button" class="btn btn-secondary border-0 px-4 py-2 rounded-3" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
let mediaFilesList = [];
let selectedMediaItem = null;

/**
 * Fetch and load all files into the Media Grid view
 */
function loadMediaManagerFiles() {
    $('#mediaGrid').html(`
        <div class="col-12 text-center py-5">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
    `);
    
    // Clear selection state
    selectedMediaItem = null;
    $('#mediaSelectedDetails').addClass('d-none');
    $('#noMediaSelectedMsg').removeClass('d-none');

    $.ajax({
        url: '<?= BASE_URL ?>admin/media/list',
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success') {
                mediaFilesList = response.files;
                renderMediaGrid(mediaFilesList);
            } else {
                $('#mediaGrid').html(`<div class="col-12 text-center py-5 text-danger"><i class="fas fa-exclamation-triangle me-2"></i>Failed to load files: ${response.message}</div>`);
            }
        },
        error: function() {
            $('#mediaGrid').html(`<div class="col-12 text-center py-5 text-danger"><i class="fas fa-exclamation-triangle me-2"></i>Connection failed.</div>`);
        }
    });
}

/**
 * Render standard files list in HTML grid
 */
function renderMediaGrid(files) {
    if (files.length === 0) {
        $('#mediaGrid').html(`<div class="col-12 text-center py-5 text-muted"><i class="far fa-folder-open d-block fs-2 mb-3"></i>No image files found in uploads folder.</div>`);
        return;
    }

    let html = '';
    files.forEach((file, index) => {
        html += `
            <div class="col media-card-wrapper" data-filename="${file.filename}" data-folder="${file.folder}">
                <div class="media-item border rounded-3 p-1 mb-2" data-index="${index}">
                    <img src="${file.url}" alt="${file.filename}" class="img-fluid rounded-2" style="height: 100px; width: 100%; object-fit: cover;">
                    <div class="p-1 text-truncate small text-center text-muted" style="font-size: 0.75rem;">${file.filename}</div>
                </div>
            </div>
        `;
    });
    $('#mediaGrid').html(html);
}

$(document).ready(function() {
    // Media refresh trigger
    $('#reloadMediaBtn').on('click', loadMediaManagerFiles);

    // Media search filter
    $('#mediaSearch').on('keyup', function() {
        const query = $(this).val().toLowerCase();
        $('.media-card-wrapper').each(function() {
            const filename = $(this).data('filename').toLowerCase();
            const folder = $(this).data('folder').toLowerCase();
            if (filename.includes(query) || folder.includes(query)) {
                $(this).removeClass('d-none');
            } else {
                $(this).addClass('d-none');
            }
        });
    });

    // Image card selection trigger
    $(document).on('click', '.media-item', function() {
        $('.media-item').removeClass('selected');
        $(this).addClass('selected');

        const index = $(this).data('index');
        selectedMediaItem = mediaFilesList[index];

        // Fill side details panel
        $('#detailsPreview').attr('src', selectedMediaItem.url);
        $('#detailsFilename').text(selectedMediaItem.filename);
        $('#detailsFolder').text(selectedMediaItem.folder);
        $('#detailsSize').text(selectedMediaItem.size);

        $('#noMediaSelectedMsg').addClass('d-none');
        $('#mediaSelectedDetails').removeClass('d-none');
    });

    // Insertion choice click
    $('#insertSelectedMediaBtn').on('click', function() {
        if (!selectedMediaItem) return;

        // Set inputs targets
        if (currentMediaInputTarget) {
            currentMediaInputTarget.val(selectedMediaItem.path);
        }
        if (currentMediaPreviewTarget) {
            currentMediaPreviewTarget.attr('src', selectedMediaItem.url).removeClass('d-none');
        }

        // Hide modal
        bootstrap.Modal.getInstance(document.getElementById('mediaManagerModal')).hide();
    });

    // Permanent Delete click
    $('#deleteSelectedMediaBtn').on('click', function() {
        if (!selectedMediaItem) return;

        Swal.fire({
            title: 'Delete Image?',
            text: `Delete ${selectedMediaItem.filename} permanently? This will remove it from the disk and may break links using it.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Yes, Delete'
        }).then((result) => {
            if (result.isConfirmed) {
                const csrfToken = $('input[name="csrf_token"]').val() || '';
                
                $.ajax({
                    url: '<?= BASE_URL ?>admin/media/delete',
                    type: 'POST',
                    data: {
                        path: selectedMediaItem.path,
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
                                loadMediaManagerFiles();
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Access Denied',
                                text: response.message,
                                confirmButtonColor: '#ef4444'
                            });
                        }
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Failed to delete file.'
                        });
                    }
                });
            }
        });
    });

    // File Upload Handler
    $('#mediaUploadForm').on('submit', function(e) {
        e.preventDefault();
        const form = $(this);
        const btn = form.find('button[type="submit"]');
        const spinner = btn.find('.spinner-border');
        const formData = new FormData(this);

        btn.prop('disabled', true);
        spinner.removeClass('d-none');

        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: formData,
            cache: false,
            contentType: false,
            processData: false,
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Uploaded!',
                        text: response.message,
                        timer: 1200,
                        showConfirmButton: false
                    }).then(() => {
                        // Switch to gallery tab and reload
                        const tabTrigger = new bootstrap.Tab(document.getElementById('library-tab'));
                        tabTrigger.show();
                        loadMediaManagerFiles();
                        
                        // Clear file input
                        form.find('input[type="file"]').val('');
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Upload Failed',
                        text: response.message,
                        confirmButtonColor: '#ef4444'
                    });
                }
                btn.prop('disabled', false);
                spinner.addClass('d-none');
            },
            error: function(xhr) {
                let errMsg = 'Failed to upload image.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errMsg = xhr.responseJSON.message;
                }
                Swal.fire({
                    icon: 'error',
                    title: 'Upload Error',
                    text: errMsg,
                    confirmButtonColor: '#ef4444'
                });
                btn.prop('disabled', false);
                spinner.addClass('d-none');
            }
        });
    });
});
</script>
