<?php
// admin/modules/console/actions.php
if (isset($_POST['page']) && $_POST['page'] !== 'console') {
    return;
}

// Add Section Item
if (isset($_POST['add_item'])) {
    $page = sanitize($_POST['page']);
    $section = sanitize($_POST['section']);
    $title = sanitize($_POST['title']);
    $subtitle = sanitize($_POST['subtitle']);
    $description = sanitize($_POST['description']);
    $description = sanitize($_POST['description']);
    $feature1 = sanitize($_POST['feature1']);
    $feature2 = sanitize($_POST['feature2']);
    $feature3 = sanitize($_POST['feature3']);

    $imagePath = "";
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../image/uploads/";
        if (!is_dir($target_dir))
            mkdir($target_dir, 0777, true);
        $filename = time() . "_item_" . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $filename;
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $imagePath = $target_file;
        }
    }

    $sql = "INSERT INTO section_items (page, section_key, title, subtitle, description, image_url, feature1, feature2, feature3) 
            VALUES ('$page', '$section', '$title', '$subtitle', '$description', '$imagePath', '$feature1', '$feature2', '$feature3')";

    if ($conn->query($sql) === TRUE) {
        header("Location: admin.php?tab=$page&msg=item_added");
        exit();
    } else {
        echo "Error adding item: " . $conn->error;
    }
}

// Update Section Item
if (isset($_POST['update_item'])) {
    $id = sanitize($_POST['item_id']);
    $page = sanitize($_POST['page']);
    $title = sanitize($_POST['title']);
    $subtitle = sanitize($_POST['subtitle']);
    $description = sanitize($_POST['description']);
    $description = sanitize($_POST['description']);
    $feature1 = sanitize($_POST['feature1']);
    $feature2 = sanitize($_POST['feature2']);
    $feature3 = sanitize($_POST['feature3']);

    $list_items = '';
    if (isset($_POST['items'])) {
        $list_items = json_encode($_POST['items']);
        $list_items = $conn->real_escape_string($list_items);
    }

    $sql = "UPDATE section_items SET title='$title', subtitle='$subtitle', description='$description', feature1='$feature1', feature2='$feature2', feature3='$feature3', list_items='$list_items'";

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../image/uploads/";
        if (!is_dir($target_dir))
            mkdir($target_dir, 0777, true);
        $filename = time() . "_item_" . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $filename;
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $sql .= ", image_url='$target_file'";
        }
    }

    $sql .= " WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        header("Location: admin.php?tab=$page&msg=item_updated");
        exit();
    } else {
        echo "Error updating item: " . $conn->error;
    }
}

// Delete Section Item
if (isset($_POST['delete_item'])) {
    $id = sanitize($_POST['item_id']);
    $page = sanitize($_POST['page']);

    $sql = "DELETE FROM section_items WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        header("Location: admin.php?tab=$page&msg=item_deleted");
        exit();
    } else {
        echo "Error deleting item: " . $conn->error;
    }
}
?>