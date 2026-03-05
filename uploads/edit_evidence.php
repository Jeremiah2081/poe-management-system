<?php
$conn = new mysqli("localhost", "root", "", "poe_system");
$id = $_GET['id'] ?? null;

// Fetch current data
$stmt = $conn->prepare("SELECT * FROM evidences WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$evidence = $stmt->get_result()->fetch_assoc();

if (isset($_POST['update_evidence'])) {
    $title = $_POST['title'];
    $desc = $_POST['description'];
    
    $upd = $conn->prepare("UPDATE evidences SET title = ?, description = ? WHERE id = ?");
    $upd->bind_param("ssi", $title, $desc, $id);
    $upd->execute();
    header("Location: index.php#evidences");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Evidence</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-10">
    <div class="max-w-lg mx-auto bg-white p-8 rounded-xl shadow">
        <h2 class="text-2xl font-bold mb-6">Edit Evidence Entry</h2>
        <form method="POST" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Title</label>
                <input name="title" value="<?= htmlspecialchars($evidence['title']) ?>" class="w-full border p-2 rounded">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Description</label>
                <textarea name="description" class="w-full border p-2 rounded h-32"><?= htmlspecialchars($evidence['description']) ?></textarea>
            </div>
            <div class="flex gap-2">
                <button name="update_evidence" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Update</button>
                <a href="index.php" class="bg-gray-200 px-4 py-2 rounded">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>