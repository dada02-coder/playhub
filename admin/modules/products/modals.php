<!-- ADD PRODUCT MODAL -->
<div class="modal fade" id="addProductModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark text-light border-secondary">
            <div class="modal-header border-secondary">
                <h5 class="modal-title font-display">Add Product</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form action="admin.php?tab=products" method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Product Name</label>
                        <input type="text" name="name" class="form-control bg-dark border-secondary text-light"
                            required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Product Description</label>
                        <input type="text" name="description" class="form-control bg-dark border-secondary text-light"
                            required>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Category</label>
                            <select name="category" class="form-select bg-dark border-secondary text-light">
                                <option value="peripherals">Peripherals</option>
                                <option value="cards">Cards</option>
                                <option value="accessories">Accessories</option>
                                <option value="merchandise">Merchandise</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Price (₱)</label>
                            <input type="number" name="price" class="form-control bg-dark border-secondary text-light"
                                required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Badge</label>
                        <select name="badge" class="form-select bg-dark border-secondary text-light">
                            <option value="none">None</option>
                            <option value="new">New</option>
                            <option value="sale">Sale</option>
                            <option value="out_of_stock">Out of Stock</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Product Image</label>
                        <input type="file" name="image" class="form-control bg-dark border-secondary text-light"
                            accept="image/*">
                    </div>
                </div>
                <div class="modal-footer border-secondary">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" name="add_product" class="btn btn-primary">Add Product</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- EDIT PRODUCT MODAL (Script to populate this is needed in footer or inline) -->
<div class="modal fade" id="editProductModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark text-light border-secondary">
            <div class="modal-header border-secondary">
                <h5 class="modal-title font-display">Edit Product</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form action="admin.php?tab=products" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" id="edit_id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Product Name</label>
                        <input type="text" name="name" id="edit_name"
                            class="form-control bg-dark border-secondary text-light" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Product Description</label>
                        <input type="text" name="description" id="edit_description"
                            class="form-control bg-dark border-secondary text-light" required>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Category</label>
                            <select name="category" id="edit_category"
                                class="form-select bg-dark border-secondary text-light">
                                <option value="peripherals">Peripherals</option>
                                <option value="cards">Cards</option>
                                <option value="accessories">Accessories</option>
                                <option value="merchandise">Merchandise</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Price (₱)</label>
                            <input type="number" name="price" id="edit_price"
                                class="form-control bg-dark border-secondary text-light" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Badge</label>
                        <select name="badge" id="edit_badge" class="form-select bg-dark border-secondary text-light">
                            <option value="none">None</option>
                            <option value="new">New</option>
                            <option value="sale">Sale</option>
                            <option value="out_of_stock">Out of Stock</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Change Image (Optional)</label>
                        <input type="file" name="image" class="form-control bg-dark border-secondary text-light"
                            accept="image/*">
                    </div>
                </div>
                <div class="modal-footer border-secondary">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" name="update_product" class="btn btn-info">Update Product</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Simple script to populate edit modal
    var editProductModal = document.getElementById('editProductModal');
    if (editProductModal) {
        editProductModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;
            var id = button.getAttribute('data-id');
            var name = button.getAttribute('data-name');
            var description = button.getAttribute('data-description');
            var category = button.getAttribute('data-category');
            var price = button.getAttribute('data-price');
            var badge = button.getAttribute('data-badge');

            var modalTitle = editProductModal.querySelector('.modal-title');
            var idInput = editProductModal.querySelector('#edit_id');
            var nameInput = editProductModal.querySelector('#edit_name');
            var descriptionInput = editProductModal.querySelector('#edit_description');
            var categoryInput = editProductModal.querySelector('#edit_category');
            var priceInput = editProductModal.querySelector('#edit_price');
            var badgeInput = editProductModal.querySelector('#edit_badge');

            // Clean value of badge if null or empty
            if (!badge) badge = 'none';

            idInput.value = id;
            nameInput.value = name;
            descriptionInput.value = description;
            categoryInput.value = category;
            priceInput.value = price;
            badgeInput.value = badge;
        });
    }
</script>