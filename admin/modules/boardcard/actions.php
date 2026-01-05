<?php
// admin/modules/boardcard/actions.php
if (isset($_POST['page']) && $_POST['page'] !== 'boardcard') {
    return;
}

if (isset($_POST['add_item'])) {
    $page = sanitize($_POST['page']);
    $section = sanitize($_POST['section']);
    $title = sanitize($_POST['title']);
    $subtitle = sanitize($_POST['subtitle']);
    $description = sanitize($_POST['description']);
    $description = sanitize($_POST['description']);
    $time_duration = sanitize($_POST['time_duration']);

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

    $sql = "INSERT INTO section_items (page, section_key, title, subtitle, description, image_url, time_duration) 
            VALUES ('$page', '$section', '$title', '$subtitle', '$description', '$imagePath', '$time_duration')";

    if ($conn->query($sql) === TRUE) {
        header("Location: admin.php?tab=$page&msg=item_added");
        exit();
    } else {
        echo "Error adding item: " . $conn->error;
    }
}

if (isset($_POST['update_item'])) {
    $id = sanitize($_POST['item_id']);
    $page = sanitize($_POST['page']);
    $title = sanitize($_POST['title']);
    $subtitle = sanitize($_POST['subtitle']);
    $description = sanitize($_POST['description']);
    $description = sanitize($_POST['description']);
    $time_duration = sanitize($_POST['time_duration']);

    $list_items = '';
    if (isset($_POST['items'])) {
        $list_items = json_encode($_POST['items']);
        $list_items = $conn->real_escape_string($list_items);
    }

    $sql = "UPDATE section_items SET title='$title', subtitle='$subtitle', description='$description', time_duration='$time_duration', list_items='$list_items'";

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