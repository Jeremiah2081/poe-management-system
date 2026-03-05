<?php
$conn = new mysqli("localhost", "root", "", "poe_system");
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

// Create uploads folder if it doesn't exist
if (!is_dir('uploads')) { mkdir('uploads', 0777, true); }

$message = "";

/* ADD STUDENT */
if (isset($_POST['add_student'])) {
    $adm = $_POST['admission_number'];
    $name = $_POST['name'];
    $gender = $_POST['gender'];
    $course = $_POST['course'];
    $phone = $_POST['phone'];

    $profilePic = null;
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == 0) {
        $profilePic = time() . "_" . $_FILES['profile_picture']['name']; // Unique name
        move_uploaded_file($_FILES['profile_picture']['tmp_name'], "uploads/" . $profilePic);
    }

    $stmt = $conn->prepare("INSERT INTO students (admission_number, name, gender, course, phone_number, profile_picture) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $adm, $name, $gender, $course, $phone, $profilePic);
    
    if ($stmt->execute()) { $message = "Student added successfully!"; }
    $stmt->close();
}

/* ADD EVIDENCE */
if (isset($_POST['add_evidence'])) {
    $adm = $_POST['admission_number'];
    $type = $_POST['evidence_type'];
    $title = $_POST['title'];
    $desc = $_POST['description'];

    $fileName = null;
    if (isset($_FILES['file']) && $_FILES['file']['error'] == 0) {
        $fileName = time() . "_" . $_FILES['file']['name'];
        move_uploaded_file($_FILES['file']['tmp_name'], "uploads/" . $fileName);
    }

    $stmt = $conn->prepare("INSERT INTO evidences (admission_number, evidence_type, title, description, file) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $adm, $type, $title, $desc, $fileName);
    
    if ($stmt->execute()) { $message = "Evidence uploaded!"; }
    $stmt->close();
}

/* SEARCH & FETCH STUDENTS */
$search = $_GET['search'] ?? '';
if ($search) {
    $stmt = $conn->prepare("SELECT * FROM students WHERE name LIKE ? OR admission_number LIKE ?");
    $searchTerm = "%$search%";
    $stmt->bind_param("ss", $searchTerm, $searchTerm);
    $stmt->execute();
    $students = $stmt->get_result();
} else {
    $students = $conn->query("SELECT * FROM students");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>POE Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

<div class="flex h-screen overflow-hidden">
    <aside id="sidebar" class="w-64 bg-slate-900 text-white flex flex-col transition-all duration-300">
        <div class="p-6 text-center font-bold text-2xl border-b border-slate-700">POE System</div>
        <nav class="flex-1 p-4 space-y-2">
            <a href="#students" class="block py-2 px-4 rounded hover:bg-blue-600 transition">Students List</a>
            <a href="#add-student" class="block py-2 px-4 rounded hover:bg-blue-600 transition">Add Student</a>
            <a href="#add-evidence" class="block py-2 px-4 rounded hover:bg-blue-600 transition">Add Evidence</a>
            <a href="#evidences" class="block py-2 px-4 rounded hover:bg-blue-600 transition">View Evidence</a>
        </nav>
    </aside>

    <main class="flex-1 overflow-y-auto p-8">
        
        <?php if($message): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4"><?= $message ?></div>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <section id="add-student" class="bg-white p-6 shadow-sm rounded-xl border border-gray-200">
                <h2 class="text-xl font-bold mb-4 text-gray-700">Register Student</h2>
                <form method="POST" enctype="multipart/form-data" class="space-y-4">
                    <input name="admission_number" placeholder="Admission ID" class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-blue-400 outline-none" required>
                    <input name="name" placeholder="Full Name" class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-blue-400 outline-none" required>
                    <div class="flex gap-4">
                        <select name="gender" class="w-1/2 border rounded-lg p-2" required>
                            <option value="">Gender</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                        <input name="course" placeholder="Course" class="w-1/2 border rounded-lg p-2" required>
                    </div>
                    <input name="phone" placeholder="Phone Number" class="w-full border rounded-lg p-2" required>
                    <label class="block text-sm text-gray-500">Profile Picture</label>
                    <input type="file" name="profile_picture" class="w-full text-sm">
                    <button name="add_student" class="w-full bg-blue-600 text-white font-semibold py-2 rounded-lg hover:bg-blue-700 transition">Save Student</button>
                </form>
            </section>

            <section id="add-evidence" class="bg-white p-6 shadow-sm rounded-xl border border-gray-200">
                <h2 class="text-xl font-bold mb-4 text-gray-700">Upload Evidence</h2>
                <form method="POST" enctype="multipart/form-data" class="space-y-4">
                    <input name="admission_number" placeholder="Student Admission ID" class="w-full border rounded-lg p-2" required>
                    <select name="evidence_type" class="w-full border rounded-lg p-2" required>
                        <option value="Photo">Photo Evidence</option>
                        <option value="Video">Video Evidence</option>
                    </select>
                    <input name="title" placeholder="Evidence Title" class="w-full border rounded-lg p-2" required>
                    <textarea name="description" placeholder="Short Description..." class="w-full border rounded-lg p-2 h-20" required></textarea>
                    <input type="file" name="file" class="w-full text-sm">
                    <button name="add_evidence" class="w-full bg-emerald-600 text-white font-semibold py-2 rounded-lg hover:bg-emerald-700 transition">Submit Evidence</button>
                </form>
            </section>
        </div>

        <div class="mt-10 bg-white p-4 rounded-xl shadow-sm flex items-center gap-4">
            <form method="GET" class="flex w-full gap-2">
                <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Search by name or admission..." class="flex-1 border rounded-lg p-2">
                <button class="bg-gray-800 text-white px-6 py-2 rounded-lg">Search</button>
            </form>
        </div>

        <section id="students" class="mt-8 bg-white shadow-sm rounded-xl overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                    <tr>
                        <th class="p-4 border-b">Student</th>
                        <th class="p-4 border-b">Admission</th>
                        <th class="p-4 border-b">Course</th>
                        <th class="p-4 border-b text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $students->fetch_assoc()): ?>
                    <tr class="hover:bg-gray-50 transition">
                        <td class="p-4 border-b flex items-center gap-3">
                            <img src="uploads/<?= $row['profile_picture'] ?: 'default.png' ?>" class="w-10 h-10 rounded-full object-cover bg-gray-200">
                            <span class="font-medium text-gray-800"><?= $row['name'] ?></span>
                        </td>
                        <td class="p-4 border-b text-gray-600"><?= $row['admission_number'] ?></td>
                        <td class="p-4 border-b text-gray-600"><?= $row['course'] ?></td>
                        <td class="p-4 border-b text-center">
                            <a href="print_poe.php?adm=<?= $row['admission_number'] ?>" class="text-blue-600 hover:underline font-semibold">Print POE</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </section>

    </main>
</div>

</body>
</html>