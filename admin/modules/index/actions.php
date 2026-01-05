<?php
// admin/modules/index/actions.php

// Ensure we only run if page is index
if (isset($_POST['page']) && $_POST['page'] !== 'index') {
    return;
}

// 4. UPDATE PAGE SECTION
if (isset($_POST['update_section'])) {
    $page = sanitize($_POST['page']);
    $section = sanitize($_POST['section']);
    $title = sanitize($_POST['title']);
    $title1 = sanitize($_POST['title1']);
    $subtitle = sanitize($_POST['subtitle']);
    $content = sanitize($_POST['content']);

    // Check if record exists
    $check = $conn->query("SELECT id FROM page_sections WHERE page='$page' AND section_key='$section'");

    $imageUpdate = "";
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../image/uploads/";
        if (!is_dir($target_dir))
            mkdir($target_dir, 0777, true);

        $filename = time() . "_sec_" . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $filename;
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $imageUpdate = ", image_url='$target_file'";
        }
    }

    if ($check->num_rows > 0) {
        $sql = "UPDATE page_sections SET title='$title', title1='$title1', subtitle='$subtitle', content='$content' $imageUpdate WHERE page='$page' AND section_key='$section'";
    } else {
        $target_file = ($imageUpdate) ? substr($imageUpdate, 12, -1) : "";
        $sql = "INSERT INTO page_sections (page, section_key, title, title1, subtitle, content, image_url) VALUES ('$page', '$section', '$title', '$title1', '$subtitle', '$content', '$target_file')";
    }

    if ($conn->query($sql) === TRUE) {
        header("Location: admin.php?tab=$page&msg=section_updated");
        exit();
    } else {
        echo "Error updating section: " . $conn->error;
    }
}

// 5. ADD SECTION ITEM
if (isset($_POST['add_item'])) {
    $page = sanitize($_POST['page']);
    $section = sanitize($_POST['section']);
    $title = sanitize($_POST['title']);
    // $title1 = sanitize($_POST['title1']);
    $subtitle = sanitize($_POST['subtitle']);
    $description = sanitize($_POST['description']);
    $link_url = sanitize($_POST['link_url']);
    $icon_class = sanitize($_POST['icon_class']);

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

    $sql = "INSERT INTO section_items (page, section_key, title, subtitle, description, image_url, link_url, icon_class) 
            VALUES ('$page', '$section', '$title', '$subtitle', '$description', '$imagePath', '$link_url', '$icon_class')";

    if ($conn->query($sql) === TRUE) {
        header("Location: admin.php?tab=$page&msg=item_added");
        exit();
    } else {
        echo "Error adding item: " . $conn->error;
    }
}

// 6. UPDATE SECTION ITEM
if (isset($_POST['update_item'])) {
    $id = sanitize($_POST['item_id']);
    $page = sanitize($_POST['page']);
    $title = sanitize($_POST['title']);
    $subtitle = sanitize($_POST['subtitle']);
    $description = sanitize($_POST['description']);
    $link_url = sanitize($_POST['link_url']);
    $icon_class = sanitize($_POST['icon_class']);

    $sql = "UPDATE section_items SET title='$title', subtitle='$subtitle', description='$description', link_url='$link_url', icon_class='$icon_class'";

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

// 7. DELETE SECTION ITEM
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