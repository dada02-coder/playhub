<!-- ==========================================
     ADD ITEM MODAL
     ========================================== -->
<div class="modal fade" id="addItemModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark text-light border-secondary">
            <div class="modal-header border-secondary">
                <h5 class="modal-title font-display">Add Content Item</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form action="admin.php" method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" name="page" id="add_item_page">
                    <input type="hidden" name="section" id="add_item_section">

                    <div class="mb-3">
                        <label class="form-label">Title / Name</label>
                        <input type="text" name="title" class="form-control bg-dark border-secondary text-light"
                            required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Subtitle / Price / Type</label>
                        <input type="text" name="subtitle" class="form-control bg-dark border-secondary text-light">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description / Details</label>
                        <textarea name="description" class="form-control bg-dark border-secondary text-light"
                            rows="3"></textarea>
                    </div>

                    <!-- PC/Console Features -->
                     <div class="mb-3 d-none" id="add_feature_fields">
                        <label class="form-label">Gaming Features</label>
                        <input type="text" name="feature1" id="add_item_feature1"
                            class="form-control bg-dark border-secondary text-light mb-2" placeholder="Feature 1">
                        <input type="text" name="feature2" id="add_item_feature2"
                            class="form-control bg-dark border-secondary text-light mb-2" placeholder="Feature 2">
                        <input type="text" name="feature3" id="add_item_feature3"
                            class="form-control bg-dark border-secondary text-light" placeholder="Feature 3">
                    </div>
                    <!-- <div class="mb-3 d-none" id="add_feature_fields">
                        <label class="form-label">Gaming Features</label>
                        <input type="text" name="feature1" class="form-control bg-dark border-secondary text-light mb-2"
                            placeholder="Feature 1 (e.g. 4K Resolution)">
                        <input type="text" name="feature2" class="form-control bg-dark border-secondary text-light mb-2"
                            placeholder="Feature 2 (e.g. 120 FPS)">
                        <input type="text" name="feature3" class="form-control bg-dark border-secondary text-light"
                            placeholder="Feature 3 (e.g. Ray Tracing)">
                    </div> -->

                    <!-- Boardcard Time Duration -->
                    <div class="mb-3 d-none" id="add_time_field">
                        <label class="form-label">Time Duration</label>
                        <input type="text" name="time_duration" class="form-control bg-dark border-secondary text-light"
                            placeholder="e.g. 2 - 4 Hours">
                    </div>

                    <div class="mb-3" id="add_link_field">
                        <label class="form-label">Link URL (Optional)</label>
                        <select name="link_url" class="form-select bg-dark border-secondary text-light">
                            <option value="">None (No Link)</option>
                            <option value="index.php">Home Page</option>
                            <option value="shop.php">Shop Page</option>
                            <option value="pc.php">PC Gaming</option>
                            <option value="console.php">Console Gaming</option>
                            <option value="boardcard.php">Board & Card Games</option>
                            <option value="contact.php">Contact Us</option>
                        </select>
                    </div>
                    <div class="mb-3" id="add_icon_field">
                        <label class="form-label">Icon Class (Optional)</label>
                        <select name="icon_class" class="form-select bg-dark border-secondary text-light">
                            <option value="">None</option>
                            <option value="fas fa-desktop">Desktop (PC)</option>
                            <option value="fas fa-gamepad">Gamepad (Console)</option>
                            <option value="fas fa-chess">Chess (Board Games)</option>
                            <option value="fas fa-users">Users (Multiplayer)</option>
                            <option value="fas fa-trophy">Trophy (Tournament)</option>
                            <option value="fas fa-calendar-alt">Calendar (Event)</option>
                            <option value="fas fa-clock">Clock (Time)</option>
                            <option value="fas fa-map-marker-alt">Map Marker</option>
                            <option value="fas fa-phone">Phone</option>
                            <option value="fas fa-envelope">Envelope (Email)</option>
                        </select>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Image</label>
                        <input type="file" name="image" class="form-control bg-dark border-secondary text-light"
                            accept="image/*">
                    </div>
                </div>
                <div class="modal-footer border-secondary">
                    <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="add_item" class="btn btn-primary">Add Item</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ==========================================
     EDIT ITEM MODAL
     ========================================== -->
<div class="modal fade" id="editItemModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark text-light border-secondary">
            <div class="modal-header border-secondary">
                <h5 class="modal-title font-display">Edit Content Item</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form action="admin.php" method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" name="item_id" id="edit_item_id">
                    <input type="hidden" name="page" id="edit_item_page">

                    <div class="mb-3">
                        <label class="form-label">Title / Name</label>
                        <input type="text" name="title" id="edit_item_title"
                            class="form-control bg-dark border-secondary text-light" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Subtitle / Price / Type</label>
                        <input type="text" name="subtitle" id="edit_item_subtitle"
                            class="form-control bg-dark border-secondary text-light">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description / Details</label>
                        <textarea name="description" id="edit_item_description"
                            class="form-control bg-dark border-secondary text-light" rows="3"></textarea>
                    </div>

                    <!-- PC/Console Features -->
                    <div class="mb-3 d-none" id="edit_feature_fields">
                        <label class="form-label">Gaming Features</label>
                        <input type="text" name="feature1" id="edit_item_feature1"
                            class="form-control bg-dark border-secondary text-light mb-2" placeholder="Feature 1">
                        <input type="text" name="feature2" id="edit_item_feature2"
                            class="form-control bg-dark border-secondary text-light mb-2" placeholder="Feature 2">
                        <input type="text" name="feature3" id="edit_item_feature3"
                            class="form-control bg-dark border-secondary text-light" placeholder="Feature 3">
                    </div>

                    <!-- Boardcard Time Duration -->
                    <div class="mb-3 d-none" id="edit_time_field">
                        <label class="form-label">Time Duration</label>
                        <input type="text" name="time_duration" id="edit_item_time_duration"
                            class="form-control bg-dark border-secondary text-light" placeholder="e.g. 2 - 4 Hours">
                    </div>

                    <div class="mb-3" id="edit_link_field">
                        <label class="form-label">Link URL</label>
                        <select name="link_url" id="edit_item_link_url"
                            class="form-select bg-dark border-secondary text-light">
                            <option value="">None (No Link)</option>
                            <option value="index.php">Home Page</option>
                            <option value="shop.php">Shop Page</option>
                            <option value="pc.php">PC Gaming</option>
                            <option value="console.php">Console Gaming</option>
                            <option value="boardcard.php">Board & Card Games</option>
                            <option value="contact.php">Contact Us</option>
                        </select>
                    </div>
                    <div class="mb-3" id="edit_icon_field">
                        <label class="form-label">Icon Class</label>
                        <select name="icon_class" id="edit_item_icon_class"
                            class="form-select bg-dark border-secondary text-light">
                            <option value="">None</option>
                            <option value="fas fa-desktop">Desktop (PC)</option>
                            <option value="fas fa-gamepad">Gamepad (Console)</option>
                            <option value="fas fa-chess">Chess (Board Games)</option>
                            <option value="fas fa-users">Users (Multiplayer)</option>
                            <option value="fas fa-trophy">Trophy (Tournament)</option>
                            <option value="fas fa-calendar-alt">Calendar (Event)</option>
                            <option value="fas fa-clock">Clock (Time)</option>
                            <option value="fas fa-map-marker-alt">Map Marker</option>
                            <option value="fas fa-phone">Phone</option>
                            <option value="fas fa-envelope">Envelope (Email)</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Change Image (Optional)</label>
                        <input type="file" name="image" class="form-control bg-dark border-secondary text-light"
                            accept="image/*">
                    </div>
                </div>
                <div class="modal-footer border-secondary">
                    <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="update_item" class="btn btn-primary">Update Item</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Populate Add Item Modal with Page/Section context
    const addItemModal = document.getElementById('addItemModal');
    if (addItemModal) {
        addItemModal.addEventListener('show.bs.modal', event => {
            const button = event.relatedTarget;
            const page = button.getAttribute('data-page');
            const section = button.getAttribute('data-section');
            addItemModal.querySelector('#add_item_page').value = page;
            addItemModal.querySelector('#add_item_section').value = section;

            // Context-based field visibility
            const featureFields = addItemModal.querySelector('#add_feature_fields');
            const timeField = addItemModal.querySelector('#add_time_field');
            const linkField = addItemModal.querySelector('#add_link_field');
            const iconField = addItemModal.querySelector('#add_icon_field');

            // Reset/default
            featureFields.classList.add('d-none');
            timeField.classList.add('d-none');
            linkField.classList.remove('d-none');
            iconField.classList.remove('d-none');

            if (page === 'pc' || page === 'console') {
                featureFields.classList.remove('d-none');
                linkField.classList.add('d-none');
                iconField.classList.add('d-none');
            } else if (page === 'boardcard') {
                timeField.classList.remove('d-none');
                linkField.classList.add('d-none');
                iconField.classList.add('d-none');
            }
        });
    }

    // Populate Edit Item Modal with Item Data
    const editItemModal = document.getElementById('editItemModal');
    if (editItemModal) {
        editItemModal.addEventListener('show.bs.modal', event => {
            const button = event.relatedTarget;
            // Parse the JSON data
            const item = JSON.parse(button.getAttribute('data-item'));

            editItemModal.querySelector('#edit_item_id').value = item.id;
            editItemModal.querySelector('#edit_item_page').value = item.page;
            editItemModal.querySelector('#edit_item_title').value = item.title || '';
            editItemModal.querySelector('#edit_item_subtitle').value = item.subtitle || '';
            editItemModal.querySelector('#edit_item_description').value = item.description || '';
            editItemModal.querySelector('#edit_item_link_url').value = item.link_url || '';
            editItemModal.querySelector('#edit_item_icon_class').value = item.icon_class || '';

            // New Fields
            editItemModal.querySelector('#edit_item_feature1').value = item.feature1 || '';
            editItemModal.querySelector('#edit_item_feature2').value = item.feature2 || '';
            editItemModal.querySelector('#edit_item_feature3').value = item.feature3 || '';
            editItemModal.querySelector('#edit_item_time_duration').value = item.time_duration || '';

            // Context-based visibility
            const page = item.page;
            const featureFields = editItemModal.querySelector('#edit_feature_fields');
            const timeField = editItemModal.querySelector('#edit_time_field');
            const linkField = editItemModal.querySelector('#edit_link_field');
            const iconField = editItemModal.querySelector('#edit_icon_field');

            // Reset
            featureFields.classList.add('d-none');
            timeField.classList.add('d-none');
            linkField.classList.remove('d-none');
            iconField.classList.remove('d-none');

            if (page === 'pc' || page === 'console') {
                featureFields.classList.remove('d-none');
                linkField.classList.add('d-none');
                iconField.classList.add('d-none');
            } else if (page === 'boardcard') {
                timeField.classList.remove('d-none');
                linkField.classList.add('d-none');
                iconField.classList.add('d-none');
            }
        });
    }
</script>