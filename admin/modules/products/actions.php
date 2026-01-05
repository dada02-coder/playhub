<?php
// admin/modules/products/actions.php

// 1. ADD NEW PRODUCT
if (isset($_POST['add_product'])) {
    // Sanitize input data
    $name = sanitize($_POST['name']);
    $description = sanitize($_POST['description']);
    $category = sanitize($_POST['category']);
    $price = sanitize($_POST['price']);
    $badge = sanitize($_POST['badge']);

    if ($badge == 'none')
        $badge = NULL;

    // Default image
    $imagePath = '../image/GI1.png';

    // Handle Image Upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../image/uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $filename = time() . "_" . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $filename;

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $imagePath = $target_file;
        }
    }

    $sql = "INSERT INTO products (name, description, category, price, image, badge) VALUES ('$name', '$description', '$category', '$price', '$imagePath', " . ($badge ? "'$badge'" : "NULL") . ")";

    if ($conn->query($sql) === TRUE) {
        header("Location: admin.php?tab=products&msg=added");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// 2. UPDATE EXISTING PRODUCT
if (isset($_POST['update_product'])) {
    $id = sanitize($_POST['id']);
    $name = sanitize($_POST['name']);
    $description = sanitize($_POST['description']);
    $category = sanitize($_POST['category']);
    $price = sanitize($_POST['price']);
    $badge = sanitize($_POST['badge']);

    if ($badge == 'none')
        $badge = NULL;

    $sql = "UPDATE products SET name='$name', description='$description', category='$category', price='$price', badge=" . ($badge ? "'$badge'" : "NULL");

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../image/uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $filename = time() . "_" . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $filename;

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $sql .= ", image='$target_file'";
        }
    }

    $sql .= " WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        header("Location: admin.php?tab=products&msg=updated");
        exit();
    } else {
        echo "Error processing update: " . $conn->error;
    }
}

// 3. DELETE PRODUCT
if (isset($_POST['delete_product'])) {
    $id = sanitize($_POST['id']);
    $sql = "DELETE FROM products WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        header("Location: admin.php?tab=products&msg=deleted");
        exit();
    } else {
        echo "Error deleting record: " . $conn->error;
    }
}
?>