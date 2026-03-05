<?php
$conn = new mysqli("localhost", "root", "", "poe_system");

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // 1. Get the filename so we can delete it from the folder
    $stmt = $conn->prepare("SELECT file FROM evidences WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        $filePath = "uploads/" . $row['file'];
        if (file_exists($filePath) && !empty($row['file'])) {
            unlink($filePath); // Deletes the physical file
        }
    }

    // 2. Delete the record from the database
    $del = $conn->prepare("DELETE FROM evidences WHERE id = ?");
    $del->bind_param("i", $id);
    $del->execute();
}

header("Location: index.php#evidences"); // Redirect back to dashboard
exit();
?>