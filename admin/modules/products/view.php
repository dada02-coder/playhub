<?php
// admin/modules/products/view.php
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="font-display">Product Management</h2>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addProductModal">
        <i class="fas fa-plus me-2"></i>Add New Product
    </button>
</div>

<!-- Product Table -->
<div class="table-responsive">
    <table class="table table-dark table-hover align-middle">
        <thead>
            <tr>
                <th scope="col">Image</th>
                <th scope="col">Name</th>
                <th scope="col">Description</th>
                <th scope="col">Category</th>
                <th scope="col">Price</th>
                <th scope="col">Badge</th>
                <th scope="col" class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $result = $conn->query("SELECT * FROM products ORDER BY id DESC");
            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo '<tr>';
                    echo '<td><img src="' . $row['image'] . '" class="admin-product-thumb" style="width:50px; height:50px; object-fit:cover; border-radius:4px;"></td>';
                    echo '<td>' . htmlspecialchars($row['name']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['description']) . '</td>';
                    echo '<td class="text-uppercase small">' . htmlspecialchars($row['category']) . '</td>';
                    echo '<td>₱' . htmlspecialchars($row['price']) . '</td>';
                    echo '<td>';
                    if ($row['badge'] == 'new')
                        echo '<span class="badge bg-primary">New</span>';
                    elseif ($row['badge'] == 'sale')
                        echo '<span class="badge bg-danger">Sale</span>';
                    elseif ($row['badge'] == 'out_of_stock')
                        echo '<span class="badge bg-secondary">Out of Stock</span>';
                    else
                        echo '<span class="text-muted">-</span>';
                    echo '</td>';
                    echo '<td class="text-end">';
                    echo '<button class="btn btn-sm btn-outline-info me-1" 
                        data-bs-toggle="modal" 
                        data-bs-target="#editProductModal" 
                        data-id="' . $row['id'] . '"
                        data-name="' . htmlspecialchars($row['name']) . '"
                        data-description="' . htmlspecialchars($row['description']) . '"
                        data-category="' . htmlspecialchars($row['category']) . '"
                        data-price="' . htmlspecialchars($row['price']) . '"
                        data-badge="' . htmlspecialchars($row['badge']) . '">
                        <i class="fas fa-edit"></i>
                      </button>';
                    echo '<form method="POST" action="admin.php?tab=products" class="d-inline" onsubmit="return confirm(\'Are you sure you want to delete this?\');">
                        <input type="hidden" name="id" value="' . $row['id'] . '">
                        <button type="submit" name="delete_product" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                      </form>';
                    echo '</td>';
                    echo '</tr>';
                }
            } else {
                echo '<tr><td colspan="6" class="text-center py-4 text-muted">No products found.</td></tr>';
            }
            ?>
        </tbody>
    </table>
</div>