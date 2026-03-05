<?php
$conn = new mysqli("localhost", "root", "", "poe_system");
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

$adm = $_GET['adm'] ?? '';

if (!$adm) {
    die("No student admission number provided.");
}

// Fetch Student Details
$stmt = $conn->prepare("SELECT * FROM students WHERE admission_number = ?");
$stmt->bind_param("s", $adm);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();

if (!$student) {
    die("Student not found.");
}

// Fetch All Evidence for this Student
$stmt_evid = $conn->prepare("SELECT * FROM evidences WHERE admission_number = ? ORDER BY id DESC");
$stmt_evid->bind_param("s", $adm);
$stmt_evid->execute();
$evidences = $stmt_evid->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>POE Report - <?= htmlspecialchars($student['name']) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none; }
            body { background: white; }
            .page-break { page-break-before: always; }
        }
    </style>
</head>
<body class="bg-gray-100 p-4 md:p-10">

    <div class="max-w-4xl mx-auto no-print mb-6 flex justify-between items-center bg-white p-4 rounded-lg shadow">
        <span class="text-gray-600 italic">Ready to print this portfolio?</span>
        <button onclick="window.print()" class="bg-blue-600 text-white px-6 py-2 rounded shadow hover:bg-blue-700">
            🖨️ Print to PDF / Paper
        </button>
    </div>

    <div class="max-w-4xl mx-auto bg-white p-10 shadow-lg border border-gray-200">
        
        <div class="flex justify-between items-start border-b-2 border-gray-800 pb-6 mb-8">
            <div>
                <h1 class="text-3xl font-bold uppercase tracking-wide">Portfolio of Evidence</h1>
                <p class="text-gray-500 mt-1">Academic Year: <?= date("Y") ?></p>
            </div>
            <div class="text-right">
                <?php if ($student['profile_picture']): ?>
                    <img src="uploads/<?= $student['profile_picture'] ?>" class="w-32 h-32 border-4 border-gray-100 shadow-sm object-cover rounded">
                <?php endif; ?>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-10">
            <div>
                <p class="text-xs uppercase text-gray-400 font-bold">Full Name</p>
                <p class="text-lg font-semibold text-gray-800"><?= $student['name'] ?></p>
            </div>
            <div>
                <p class="text-xs uppercase text-gray-400 font-bold">Admission Number</p>
                <p class="text-lg font-semibold text-gray-800"><?= $student['admission_number'] ?></p>
            </div>
            <div>
                <p class="text-xs uppercase text-gray-400 font-bold">Course of Study</p>
                <p class="text-lg font-semibold text-gray-800"><?= $student['course'] ?></p>
            </div>
            <div>
                <p class="text-xs uppercase text-gray-400 font-bold">Contact Info</p>
                <p class="text-lg font-semibold text-gray-800"><?= $student['phone_number'] ?></p>
            </div>
        </div>

        <h2 class="text-xl font-bold border-b-2 border-gray-200 mb-6 pb-2">Submitted Artifacts & Evidence</h2>

        <div class="space-y-8">
            <?php if ($evidences->num_rows > 0): ?>
                <?php while ($ev = $evidences->fetch_assoc()): ?>
                    <div class="flex gap-6 items-start">
                        <div class="w-1/3">
                            <?php if ($ev['evidence_type'] == "Photo" && $ev['file']): ?>
                                <img src="uploads/<?= $ev['file'] ?>" class="w-full rounded border p-1 bg-white">
                            <?php elseif ($ev['evidence_type'] == "Video"): ?>
                                <div class="bg-gray-100 p-4 rounded border text-center text-xs text-gray-500 italic">
                                    [Video Evidence: <?= $ev['file'] ?>]
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="w-2/3">
                            <h3 class="text-lg font-bold text-gray-800"><?= $ev['title'] ?></h3>
                            <span class="inline-block px-2 py-1 bg-gray-200 text-[10px] uppercase font-bold rounded mb-2">
                                <?= $ev['evidence_type'] ?>
                            </span>
                            <p class="text-gray-600 text-sm leading-relaxed">
                                <?= nl2br(htmlspecialchars($ev['description'])) ?>
                            </p>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="text-center text-gray-400 py-10">No evidence items have been uploaded yet.</p>
            <?php endif; ?>
        </div>

        <div class="mt-20 border-t pt-10 grid grid-cols-2 gap-10">
            <div class="text-center">
                <div class="border-b border-gray-400 h-10 w-48 mx-auto"></div>
                <p class="text-xs mt-2 text-gray-500 uppercase">Student Signature</p>
            </div>
            <div class="text-center">
                <div class="border-b border-gray-400 h-10 w-48 mx-auto"></div>
                <p class="text-xs mt-2 text-gray-500 uppercase">Assessor Signature & Stamp</p>
            </div>
        </div>

    </div>

    <p class="text-center text-xs text-gray-400 mt-10 no-print">
        Generated by POE System v1.0 • <?= date("F d, Y") ?>
    </p>

</body>
</html>