<?php
include 'config.php'; // DB connection and session start

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please login first']);
    exit;
}

$userId = $_SESSION['user_id'];
$content = isset($_POST['content']) ? trim($_POST['content']) : '';
$imagePaths = [];


if (isset($_FILES['images'])) {
    foreach ($_FILES['images']['tmp_name'] as $key => $tmpName) {
        if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
            $fileName = $_FILES['images']['name'][$key];
            $fileTmpPath = $_FILES['images']['tmp_name'][$key];
            $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            $allowedExts = ['jpg', 'jpeg', 'png', 'gif'];

            if (in_array($fileExtension, $allowedExts)) {
                $newFileName = md5(time() . $fileName . $key) . '.' . $fileExtension;
                $uploadFileDir = 'uploads/'; // ensure this folder exists and writable
                $destPath = $uploadFileDir . $newFileName;

                if (move_uploaded_file($fileTmpPath, $destPath)) {
                    $imagePaths[] = $destPath; // store relative path
                }
            }
        }
    }
}


$imagePathJson = !empty($imagePaths) ? json_encode($imagePaths) : '';

// Insert into posts table
$sql = "INSERT INTO posts (user_id, content, image) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iss", $userId, $content, $imagePathJson);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Post created successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to create post']);
}

$stmt->close();
$conn->close();
