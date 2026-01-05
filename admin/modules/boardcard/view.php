<?php
// admin/modules/boardcard/view.php
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="font-display">Our Game Library</h3>
    <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#addItemModal" data-page="boardcard"
        data-section="library">
        <i class="fas fa-plus me-1"></i> Add To Library
    </button>
</div>
<div class="table-responsive mb-5">
    <table class="table table-dark table-hover align-middle">
        <thead>
            <tr>
                <th>Image</th>
                <th>Name</th>
                <th>Type</th>
                <th>Time</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php $blib = $conn->query("SELECT * FROM section_items WHERE page='boardcard' AND section_key='library'");
            while ($row = $blib->fetch_assoc()): ?>
                <tr>
                    <td><img src="<?php echo $row['image_url']; ?>" width="50"></td>
                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                    <td><?php echo htmlspecialchars($row['subtitle']); ?></td>
                    <td><?php echo htmlspecialchars($row['time_duration'] ?? '-'); ?></td>
                    <td>
                        <button class="btn btn-sm btn-info edit-item-btn" data-bs-toggle="modal"
                            data-bs-target="#editItemModal" data-item='<?php echo json_encode($row); ?>'><i
                                class="fas fa-edit"></i></button>
                        <form method="POST" action="admin.php?tab=boardcard" class="d-inline"
                            onsubmit="return confirm('Delete?');"><input type="hidden" name="page" value="boardcard"><input
                                type="hidden" name="item_id" value="<?php echo $row['id']; ?>"><button type="submit"
                                name="delete_item" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>



<!-- Events (Inline Forms) -->
<h3 class="font-display mb-3">Events Cards</h3>
<div class="row g-4">
    <?php
    $bevents = $conn->query("SELECT * FROM section_items WHERE page='boardcard' AND section_key='events'");
    while ($row = $bevents->fetch_assoc()):
        $items = json_decode($row['list_items'] ?? '[]', true);
        if (!$items)
            $items = [];
        ?>
        <div class="col-md-4">
            <div class="card bg-dark border-secondary h-100">
                <div class="card-header border-secondary font-display">
                    <?php echo htmlspecialchars($row['title']); ?>
                </div>
                <div class="card-body">
                    <form action="admin.php?tab=boardcard" method="POST">
                        <input type="hidden" name="update_item" value="1">
                        <input type="hidden" name="item_id" value="<?php echo $row['id']; ?>">
                        <input type="hidden" name="page" value="boardcard">
                        <input type="hidden" name="title" value="<?php echo htmlspecialchars($row['title']); ?>">

                        <div class="mb-3">
                            <label class="form-label">Icon Class</label>
                            <input type="text" name="icon_class" class="form-control bg-dark border-secondary text-light"
                                value="<?php echo htmlspecialchars($row['icon_class']); ?>">
                        </div>

                        <?php if ($row['title'] == 'Weekly Tournaments'): ?>
                            <label class="form-label">Schedule</label>
                            <div class="table-responsive">
                                <table class="table table-dark table-sm table-borderless">
                                    <thead>
                                        <tr>
                                            <th>Day</th>
                                            <th>Event</th>
                                            <th>Time</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php for ($i = 0; $i < 7; $i++):
                                            $day = isset($items[$i]['day']) ? $items[$i]['day'] : '';
                                            $title = isset($items[$i]['title']) ? $items[$i]['title'] : '';
                                            $time = isset($items[$i]['time']) ? $items[$i]['time'] : '';
                                            ?>
                                            <tr>
                                                <td><input type="text" name="items[<?php echo $i; ?>][day]"
                                                        class="form-control form-control-sm bg-dark border-secondary text-light"
                                                        value="<?php echo htmlspecialchars($day); ?>" placeholder="Day"></td>
                                                <td><input type="text" name="items[<?php echo $i; ?>][title]"
                                                        class="form-control form-control-sm bg-dark border-secondary text-light"
                                                        value="<?php echo htmlspecialchars($title); ?>" placeholder="Event"></td>
                                                <td><input type="text" name="items[<?php echo $i; ?>][time]"
                                                        class="form-control form-control-sm bg-dark border-secondary text-light"
                                                        value="<?php echo htmlspecialchars($time); ?>" placeholder="Time"></td>
                                            </tr>
                                        <?php endfor; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: // Game Nights / Special Events ?>
                            <label class="form-label">Details</label>
                            <div class="table-responsive">
                                <table class="table table-dark table-sm table-borderless">
                                    <thead>
                                        <tr>
                                            <th>Title</th>
                                            <th>Description</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php for ($i = 0; $i < 5; $i++):
                                            $title = isset($items[$i]['title']) ? $items[$i]['title'] : '';
                                            $desc = isset($items[$i]['description']) ? $items[$i]['description'] : '';
                                            ?>
                                            <tr>
                                                <td><input type="text" name="items[<?php echo $i; ?>][title]"
                                                        class="form-control form-control-sm bg-dark border-secondary text-light"
                                                        value="<?php echo htmlspecialchars($title); ?>" placeholder="Title"></td>
                                                <td><input type="text" name="items[<?php echo $i; ?>][description]"
                                                        class="form-control form-control-sm bg-dark border-secondary text-light"
                                                        value="<?php echo htmlspecialchars($desc); ?>" placeholder="Description">
                                                </td>
                                            </tr>
                                        <?php endfor; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>

                        <button type="submit" class="btn btn-primary w-100 mt-3">Update Content</button>
                    </form>
                </div>
            </div>
        </div>
    <?php endwhile; ?>
</div>