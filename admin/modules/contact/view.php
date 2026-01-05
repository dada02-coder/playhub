<?php
// admin/modules/contact/view.php
?>
<!-- Contact Section Header Removed -->

<!-- Contact Info (Inline Forms) -->
<h3 class="font-display mb-3">Contact Info Cards</h3>
<div class="row g-4">
    <?php
    $cinfo = $conn->query("SELECT * FROM section_items WHERE page='contact' AND section_key='contact_info'");
    while ($row = $cinfo->fetch_assoc()):
        ?>
        <div class="col-md-6 col-lg-3">
            <div class="card bg-dark border-secondary h-100">
                <div class="card-header border-secondary font-display text-center">
                    <?php echo htmlspecialchars($row['title']); ?>
                </div>
                <div class="card-body">
                    <form action="admin.php?tab=contact" method="POST">
                        <input type="hidden" name="update_item" value="1">
                        <input type="hidden" name="item_id" value="<?php echo $row['id']; ?>">
                        <input type="hidden" name="page" value="contact">
                        <input type="hidden" name="title" value="<?php echo htmlspecialchars($row['title']); ?>">

                        <div class="mb-3 text-center">
                            <label class="form-label">Icon</label>
                            <div class="mb-2"><i class="<?php echo htmlspecialchars($row['icon_class']); ?> fa-2x"></i>
                            </div>
                            <select name="icon_class" class="form-select bg-dark border-secondary text-light">
                                <option value="<?php echo htmlspecialchars($row['icon_class']); ?>" selected>
                                    <?php echo htmlspecialchars($row['icon_class']); ?> (Current)
                                </option>
                                <option value="fas fa-map-marker-alt">Map Marker</option>
                                <option value="fas fa-phone">Phone</option>
                                <option value="fas fa-envelope">Envelope</option>
                                <option value="fas fa-clock">Clock</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Content (One per line)</label>
                            <textarea name="description" class="form-control bg-dark border-secondary text-light"
                                rows="5"><?php echo htmlspecialchars($row['description']); ?></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Update Content</button>
                    </form>
                </div>
            </div>
        </div>
    <?php endwhile; ?>
</div>