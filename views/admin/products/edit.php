<?php
// views/admin/products/edit.php
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-dark mb-0"><i class="fas fa-pen text-primary me-2"></i>Edit Product</h3>
    <a href="<?= BASE_URL ?>admin/products" class="btn btn-outline-secondary px-3 rounded-3 border-0 bg-white shadow-sm">
        <i class="fas fa-arrow-left me-1"></i> Back to List
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="admin-card border-0 shadow-sm">
            <div class="card-header-admin border-0">
                <h5 class="card-title mb-0 fw-bold text-secondary">Modify Product Details</h5>
            </div>
            
            <div class="card-body-admin p-4">
                <form id="editProductForm" action="<?= BASE_URL ?>admin/products/update" method="POST">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= $product['id'] ?>">
                    
                    <div class="row">
                        <!-- Product Name & Slug -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-medium">Product Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="product_name" class="form-control px-3 py-2" required value="<?= sanitize($product['name']) ?>">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-medium">Product URL Slug</label>
                            <input type="text" name="slug" id="product_slug" class="form-control px-3 py-2" value="<?= sanitize($product['slug']) ?>">
                        </div>
                    </div>

                    <div class="row">
                        <!-- Categories and Subcategory cascading dropdowns -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-medium">Category <span class="text-danger">*</span></label>
                            <select name="category_id" id="category_id" class="form-select px-3 py-2" required>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat['id'] ?>" <?= $product['category_id'] == $cat['id'] ? 'selected' : '' ?>><?= sanitize($cat['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-medium">Subcategory</label>
                            <select name="subcategory_id" id="subcategory_id" class="form-select px-3 py-2">
                                <option value="">Select subcategory (optional)</option>
                                <?php foreach ($subcategories as $sub): ?>
                                    <option value="<?= $sub['id'] ?>" <?= $product['subcategory_id'] == $sub['id'] ? 'selected' : '' ?>><?= sanitize($sub['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Price and Featured Option -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-medium">Price ($) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="price" class="form-control px-3 py-2" required value="<?= $product['price'] ?>" min="0">
                        </div>
                        
                        <div class="col-md-6 mb-3 d-flex align-items-center mt-3 mt-md-0">
                            <div class="form-check mt-3">
                                <input type="checkbox" name="featured" class="form-check-input" id="featuredProduct" <?= $product['featured'] == 1 ? 'checked' : '' ?>>
                                <label class="form-check-label text-dark fw-medium" for="featuredProduct">Mark as Featured Product</label>
                            </div>
                        </div>
                    </div>

                    <!-- Short Description -->
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-medium">Short Description</label>
                        <textarea name="short_description" class="form-control px-3 py-2" rows="2"><?= sanitize($product['short_description'] ?: '') ?></textarea>
                    </div>

                    <!-- Full Description CKEditor -->
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-medium">Full Description</label>
                        <textarea name="full_description" id="full_description" class="form-control px-3 py-2" rows="5"><?= sanitize($product['full_description'] ?: '') ?></textarea>
                    </div>

                    <!-- Main Product Image -->
                    <div class="mb-4">
                        <label class="form-label text-muted small fw-medium">Main Product Image <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="text" name="image" id="product-main-image" class="form-control px-3 py-2" value="<?= sanitize($product['image']) ?>" readonly required style="border-top-left-radius: 8px; border-bottom-left-radius: 8px;">
                            <button class="btn btn-outline-primary px-3" type="button" id="select-main-image-btn" style="border-top-right-radius: 8px; border-bottom-right-radius: 8px;">
                                <i class="fas fa-image me-1"></i> Media Library
                            </button>
                        </div>
                        <div class="mt-2">
                            <img id="product-main-preview" src="<?= UPLOAD_URL . sanitize($product['image']) ?>" class="img-thumbnail" style="max-height: 120px; object-fit: contain;">
                        </div>
                    </div>

                    <!-- Gallery Images Grid selection -->
                    <div class="mb-4 p-3 border rounded-3 bg-light">
                        <label class="form-label text-dark fw-bold mb-2">Product Gallery Images</label>
                        <div class="row row-cols-2 row-cols-sm-3 row-cols-md-5 g-3 mb-3" id="product-gallery-grid">
                            <?php 
                            $galleryIndex = 0;
                            foreach ($gallery as $galItem): 
                                $galleryIndex++;
                            ?>
                                <div class="col gallery-item-block mb-2 animate-fade-in" id="gallery-block-<?= $galleryIndex ?>">
                                    <div class="position-relative border rounded p-1 bg-white shadow-xs">
                                        <img src="<?= UPLOAD_URL . sanitize($galItem['image']) ?>" class="img-fluid rounded" style="height: 90px; width: 100%; object-fit: cover;">
                                        <input type="hidden" name="gallery_images[]" value="<?= sanitize($galItem['image']) ?>">
                                        <button type="button" class="btn btn-danger btn-sm rounded-circle position-absolute top-0 end-0 m-1 remove-gallery-block-btn" data-id="<?= $galleryIndex ?>" style="width:22px; height:22px; padding:0; line-height:22px; font-size: 0.7rem;">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <button type="button" class="btn btn-outline-primary btn-sm px-3 rounded-2" id="add-gallery-img-btn">
                            <i class="fas fa-plus me-1"></i> Add Image to Gallery
                        </button>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-medium">Product Status</label>
                            <select name="status" class="form-select px-3 py-2">
                                <option value="active" <?= $product['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                                <option value="inactive" <?= $product['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 border-top pt-4">
                        <a href="<?= BASE_URL ?>admin/products" class="btn btn-secondary px-4 py-2 border-0 rounded-3">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4 py-2 border-0 rounded-3 bg-primary-gradient">
                            <span class="spinner-border spinner-border-sm d-none me-2" role="status" aria-hidden="true"></span>
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Include centralized Media Manager Modal Popup -->
<?php require_once VIEWS_DIR . '/admin/media/popup.php'; ?>

<script>
$(document).ready(function() {
    // 1. Setup CKEditor for Full Description
    if (window.ClassicEditor) {
        ClassicEditor.create(document.querySelector('#full_description'), {
            toolbar: ['heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote', 'undo', 'redo']
        }).catch(error => {
            console.error(error);
        });
    }

    // 2. Main product image selector
    initMediaSelector('#select-main-image-btn', '#product-main-image', '#product-main-preview');

    // 3. Gallery list selector
    let tempGalleryIndex = <?= $galleryIndex ?>;
    $(document).on('click', '#add-gallery-img-btn', function() {
        tempGalleryIndex++;
        const uniqueInputId = `gallery-input-${tempGalleryIndex}`;
        const uniquePreviewId = `gallery-preview-${tempGalleryIndex}`;
        
        const html = `
            <div class="col gallery-item-block mb-2 animate-fade-in" id="gallery-block-${tempGalleryIndex}">
                <div class="position-relative border rounded p-1 bg-white shadow-xs">
                    <img id="${uniquePreviewId}" class="img-fluid rounded" style="height: 90px; width: 100%; object-fit: cover;">
                    <input type="hidden" name="gallery_images[]" id="${uniqueInputId}">
                    <button type="button" class="btn btn-danger btn-sm rounded-circle position-absolute top-0 end-0 m-1 remove-gallery-block-btn" data-id="${tempGalleryIndex}" style="width:22px; height:22px; padding:0; line-height:22px; font-size: 0.7rem;">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        `;
        $('#product-gallery-grid').append(html);
        
        currentMediaInputTarget = $(`#${uniqueInputId}`);
        currentMediaPreviewTarget = $(`#${uniquePreviewId}`);
        
        const modal = new bootstrap.Modal(document.getElementById('mediaManagerModal'));
        modal.show();
        loadMediaManagerFiles();
    });

    $(document).on('click', '.remove-gallery-block-btn', function() {
        const blockId = $(this).data('id');
        $(`#gallery-block-${blockId}`).remove();
    });

    // 4. Auto-generate slug from name input
    $('#product_name').on('keyup', function() {
        const title = $(this).val();
        const slug = title.toLowerCase()
            .replace(/[^a-z0-9 -]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-');
        $('#product_slug').val(slug);
    });

    // 5. AJAX Cascading Subcategories selector
    $('#category_id').on('change', function() {
        const categoryId = $(this).val();
        const subDropdown = $('#subcategory_id');
        
        subDropdown.html('<option value="">Loading subcategories...</option>');
        
        $.ajax({
            url: '<?= BASE_URL ?>admin/subcategories/get-by-category',
            type: 'GET',
            data: { category_id: categoryId },
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    let html = '<option value="">Select subcategory (optional)</option>';
                    response.subcategories.forEach(function(sub) {
                        html += `<option value="${sub.id}">${sub.name}</option>`;
                    });
                    subDropdown.html(html);
                } else {
                    subDropdown.html('<option value="">Failed to load subcategories</option>');
                }
            },
            error: function() {
                subDropdown.html('<option value="">Error loading subcategories</option>');
            }
        });
    });

    // 6. Submit product form
    $('#editProductForm').on('submit', function(e) {
        e.preventDefault();
        const form = $(this);
        const btn = form.find('button[type="submit"]');
        const spinner = btn.find('.spinner-border');

        btn.prop('disabled', true);
        spinner.removeClass('d-none');

        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: form.serialize(),
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Product Saved',
                        text: response.message,
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = response.redirect;
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: response.message,
                        confirmButtonColor: '#ef4444'
                    });
                    btn.prop('disabled', false);
                    spinner.addClass('d-none');
                }
            },
            error: function(xhr) {
                let errMsg = 'Failed to update product details.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errMsg = xhr.responseJSON.message;
                }
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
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
