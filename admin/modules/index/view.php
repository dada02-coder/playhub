<?php
// admin/modules/index/view.php
?>
<h3 class="font-display mb-3">Hero Section</h3>
<?php
$hero = $conn->query("SELECT * FROM page_sections WHERE page='index' AND section_key='hero'")->fetch_assoc();
?>
<div class="card bg-dark border-secondary mb-5">
    <div class="card-body">
        <form action="admin.php?tab=index" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="page" value="index">
            <input type="hidden" name="section" value="hero">
            <div class="mb-3">
                <label class="form-label">Hero Title</label>
                <input type="text" name="title" class="form-control bg-dark border-secondary text-light"
                    value="<?php echo isset($hero['title']) ? htmlspecialchars($hero['title']) : ''; ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Hero Title (Red)</label>
                <input type="text" name="title1" class="form-control bg-dark border-secondary text-light"
                    value="<?php echo isset($hero['title1']) ? htmlspecialchars($hero['title1']) : ''; ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Hero Subtitle</label>
                <input type="text" name="subtitle" class="form-control bg-dark border-secondary text-light"
                    value="<?php echo isset($hero['subtitle']) ? htmlspecialchars($hero['subtitle']) : ''; ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Hero Description</label>
                <textarea name="content" class="form-control bg-dark border-secondary text-light"
                    rows="3"><?php echo isset($hero['content']) ? htmlspecialchars($hero['content']) : ''; ?></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Background Image (Optional)</label>
                <input type="file" name="image" class="form-control bg-dark border-secondary text-light">
            </div>
            <button type="submit" name="update_section" class="btn btn-primary">Update Hero Section</button>
        </form>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="font-display">Gaming Categories</h3>
    <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#addItemModal" data-page="index"
        data-section="categories">
        <i class="fas fa-plus me-1"></i> Add Category
    </button>
</div>
<!-- Categories Table -->
<div class="table-responsive mb-5">
    <table class="table table-dark table-hover align-middle">
        <thead>
            <tr>
                <th>Image</th>
                <th>Title</th>
                <th>Subtitle</th>
                <th>Link</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $cats = $conn->query("SELECT * FROM section_items WHERE page='index' AND section_key='categories'");
            while ($row = $cats->fetch_assoc()): ?>
                <tr>
                    <td><img src="<?php echo $row['image_url']; ?>" width="50"></td>
                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                    <td><?php echo htmlspecialchars($row['subtitle']); ?></td>
                    <td><?php echo htmlspecialchars($row['link_url']); ?></td>
                    <td>
                        <button class="btn btn-sm btn-info edit-item-btn" data-bs-toggle="modal"
                            data-bs-target="#editItemModal" data-item='<?php echo json_encode($row); ?>'>
                            <i class="fas fa-edit"></i>
                        </button>
                        <form method="POST" action="admin.php?tab=index" class="d-inline"
                            onsubmit="return confirm('Delete?');">
                            <input type="hidden" name="page" value="index">
                            <input type="hidden" name="item_id" value="<?php echo $row['id']; ?>">
                            <button type="submit" name="delete_item" class="btn btn-sm btn-danger"><i
                                    class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="font-display">Inside Nøøk (Gallery)</h3>
    <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#addItemModal" data-page="index"
        data-section="gallery">
        <i class="fas fa-plus me-1"></i> Add Gallery Item
    </button>
</div>
<!-- Gallery Table -->
<div class="table-responsive">
    <table class="table table-dark table-hover align-middle">
        <thead>
            <tr>
                <th>Image</th>
                <th>Title</th>
                <th>Subtitle</th>
                <th>Icon</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $gals = $conn->query("SELECT * FROM section_items WHERE page='index' AND section_key='gallery'");
            while ($row = $gals->fetch_assoc()): ?>
                <tr>
                    <td><img src="<?php echo $row['image_url']; ?>" width="50"></td>
                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                    <td><?php echo htmlspecialchars($row['subtitle']); ?></td>
                    <td><?php echo htmlspecialchars($row['icon_class']); ?></td>
                    <td>
                        <button class="btn btn-sm btn-info edit-item-btn" data-bs-toggle="modal"
                            data-bs-target="#editItemModal" data-item='<?php echo json_encode($row); ?>'>
                            <i class="fas fa-edit"></i>
                        </button>
                        <form method="POST" action="admin.php?tab=index" class="d-inline"
                            onsubmit="return confirm('Delete?');">
                            <input type="hidden" name="page" value="index">
                            <input type="hidden" name="item_id" value="<?php echo $row['id']; ?>">
                            <button type="submit" name="delete_item" class="btn btn-sm btn-danger"><i
                                    class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>