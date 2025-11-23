<?php
include 'db.php';
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["status" => "error", "message" => "Invalid request method"]);
    exit;
}

$text = trim($_POST['text'] ?? '');
$image = '';

if ($text === '') {
    echo json_encode(["status" => "error", "message" => "Announcement text required"]);
    exit;
}

try {
    // handle optional image
    if (!empty($_FILES['image']['name'])) {
        $targetDir = __DIR__ . "/../uploads/";
        if (!file_exists($targetDir))
            mkdir($targetDir, 0777, true);
        $image = time() . '_' . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $targetDir . $image);
    }

    $stmt = $pdo->prepare("INSERT INTO announcements (text, image, created_at) VALUES (:text, :image, NOW())");
    $stmt->execute([':text' => $text, ':image' => $image]);

    echo json_encode(["status" => "success"]);
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>