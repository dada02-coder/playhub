<?php
// admin/modules/pc/view.php
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="font-display">Featured PC Games</h3>
    <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#addItemModal" data-page="pc"
        data-section="featured_games">
        <i class="fas fa-plus me-1"></i> Add Game
    </button>
</div>
<div class="table-responsive mb-5">
    <table class="table table-dark table-hover align-middle">
        <thead>
            <tr>
                <th>Image</th>
                <th>Name</th>
                <th>Genre</th>
                <th>Desc</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $pc_games = $conn->query("SELECT * FROM section_items WHERE page='pc' AND section_key='featured_games'");
            while ($row = $pc_games->fetch_assoc()): ?>
                <tr>
                    <td><img src="<?php echo $row['image_url']; ?>" width="50"></td>
                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                    <td><?php echo htmlspecialchars($row['subtitle']); ?></td>
                    <td><?php echo substr(htmlspecialchars($row['description']), 0, 50) . '...'; ?></td>
                    <td>
                        <button class="btn btn-sm btn-info edit-item-btn" data-bs-toggle="modal"
                            data-bs-target="#editItemModal" data-item='<?php echo json_encode($row); ?>'><i
                                class="fas fa-edit"></i></button>
                        <form method="POST" action="admin.php?tab=pc" class="d-inline"
                            onsubmit="return confirm('Delete?');"><input type="hidden" name="page" value="pc"><input
                                type="hidden" name="item_id" value="<?php echo $row['id']; ?>"><button type="submit"
                                name="delete_item" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>



<!-- Rates (Inline Forms) -->
<h3 class="font-display mb-3">PC Gaming Rates Cards</h3>
<div class="row g-4">
    <?php
    $rates = $conn->query("SELECT * FROM section_items WHERE page='pc' AND section_key='rates'");
    while ($row = $rates->fetch_assoc()):
        ?>
        <div class="col-md-4">
            <div class="card bg-dark border-secondary h-100">
                <div class="card-header border-secondary font-display">
                    <?php echo htmlspecialchars($row['title']); ?>
                </div>
                <div class="card-body">
                    <form action="admin.php?tab=pc" method="POST">
                        <input type="hidden" name="update_item" value="1">
                        <input type="hidden" name="item_id" value="<?php echo $row['id']; ?>">
                        <input type="hidden" name="page" value="pc">
                        <input type="hidden" name="title" value="<?php echo htmlspecialchars($row['title']); ?>">

                        <div class="row mb-3">
                            <div class="col-6">
                                <label class="form-label">Price</label>
                                <input type="text" name="prices" class="form-control bg-dark border-secondary text-light"
                                    value="<?php echo htmlspecialchars($row['prices']); ?>">
                            </div>
                            <div class="col-6">
                                <label class="form-label">Period (e.g. /hour)</label>
                                <input type="text" name="subtitle" class="form-control bg-dark border-secondary text-light"
                                    value="<?php echo htmlspecialchars($row['subtitle']); ?>">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Features (One per line)</label>
                            <textarea name="description" class="form-control bg-dark border-secondary text-light"
                                rows="6"><?php echo htmlspecialchars($row['description']); ?></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Update Content</button>
                    </form>
                </div>
            </div>
        </div>
    <?php endwhile; ?>
</div>