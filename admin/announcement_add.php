<?php
include_once '../connection.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $imageName = "";

    // Check if image is uploaded
    if (!empty($_FILES['image']['name'])) {
        $uploadDir = "../uploads/";
        $imageName = time() . "_" . basename($_FILES['image']['name']);
        $targetPath = $uploadDir . $imageName;

        move_uploaded_file($_FILES['image']['tmp_name'], $targetPath);
    }

    $sql = "INSERT INTO announcements (title, content, image, created_at) 
            VALUES (?, ?, ?, NOW())";

    $stmt = $con->prepare($sql);
    $stmt->bind_param("sss", $title, $content, $imageName);

    if ($stmt->execute()) {
        header("Location: announcement.php?success=1");
    } else {
        header("Location: announcement.php?error=1");
    }
}
?>
