<?php
session_start();
require_once __DIR__ . '/../config/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'student') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$assignment_id = isset($_POST['assignment_id']) ? (int)$_POST['assignment_id'] : 0;
if (!$assignment_id) {
    echo json_encode(['success' => false, 'message' => 'Missing assignment id']);
    exit;
}

if (!isset($_FILES['submission_file']) || $_FILES['submission_file']['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(['success' => false, 'message' => 'Please select a file to upload.']);
    exit;
}

$allowed = ['pdf','doc','docx','zip'];
$filename = $_FILES['submission_file']['name'];
$ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
if (!in_array($ext, $allowed)) {
    echo json_encode(['success' => false, 'message' => 'Invalid file type. Only PDF, DOC, DOCX, ZIP allowed.']);
    exit;
}

$uploadDir = __DIR__ . '/../uploads/submissions/';
if (!file_exists($uploadDir)) mkdir($uploadDir, 0777, true);
$new_filename = 'ans_' . $assignment_id . '_' . $user_id . '_' . time() . '.' . $ext;
$upload_path  = $uploadDir . $new_filename;

if (!move_uploaded_file($_FILES['submission_file']['tmp_name'], $upload_path)) {
    echo json_encode(['success' => false, 'message' => 'Failed to move uploaded file.']);
    exit;
}

$relativePath = 'uploads/submissions/' . $new_filename;
try {
    $stmt = $pdo->prepare("INSERT INTO submissions (assignment_id, student_id, file_path) VALUES (?, ?, ?)");
    $ok = $stmt->execute([$assignment_id, $user_id, $relativePath]);
    if ($ok) {
        echo json_encode(['success' => true]);
    } else {
        // remove file on DB failure
        @unlink($upload_path);
        echo json_encode(['success' => false, 'message' => 'Failed to save submission record.']);
    }
} catch (Exception $e) {
    @unlink($upload_path);
    echo json_encode(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
}

?>
