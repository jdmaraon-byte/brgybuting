<?php
include_once '../connection.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $id = $_POST['id'];
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    // Get current image
    $q = $con->prepare("SELECT image FROM announcements WHERE id = ?");
    $q->bind_param("i", $id);
    $q->execute();
    $current = $q->get_result()->fetch_assoc();
    $currentImage = $current['image'];

    // Handle new image upload
    $newImage = $currentImage; // default: keep the same image

    if (!empty($_FILES['image']['name'])) {
        $uploadDir = "../uploads/";
        $newImage = time() . "_" . basename($_FILES['image']['name']);
        $targetPath = $uploadDir . $newImage;

        // Upload new image
        move_uploaded_file($_FILES['image']['tmp_name'], $targetPath);

        // DELETE old image if exists
        if (!empty($currentImage) && file_exists("../uploads/" . $currentImage)) {
            unlink("../uploads/" . $currentImage);
        }
    }

    // Update DB
    $sql = "UPDATE announcements SET title=?, content=?, image=? WHERE id=?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("sssi", $title, $content, $newImage, $id);

    if ($stmt->execute()) {
        header("Location: announcement.php?updated=1");
    } else {
        header("Location: announcement.php?error=1");
    }
}
?>
