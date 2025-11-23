<?php
session_start();
require_once "db_connect.php";

header("Content-Type: application/json");

$input = json_decode(file_get_contents("php://input"), true);
$id = $input['id'] ?? null;
$status = $input['status'] ?? null;

if (!$id || !$status) {
    echo json_encode(["status" => "error", "message" => "Missing record ID or status"]);
    exit;
}

try {
    // 1️⃣ Update the burials table
    $stmt = $conn->prepare("UPDATE burials SET status = ?, updatedAt = NOW() WHERE burialId = ?");
    $stmt->bind_param("si", $status, $id);
    $stmt->execute();

    if ($stmt->affected_rows === 0) {
        echo json_encode(["status" => "error", "message" => "No burial record updated."]);
        exit;
    }

    // 2️⃣ Get lot info related to the burial
    $query = "SELECT area, block, rowNumber, lotNumber FROM burials WHERE burialId = ?";
    $getLot = $conn->prepare($query);
    $getLot->bind_param("i", $id);
    $getLot->execute();
    $result = $getLot->get_result();
    $lot = $result->fetch_assoc();

    if ($lot) {
        // Decide what the lot's new status should be
        $lotStatus = null;

        if (strtolower($status) === 'buried') {
            $lotStatus = 'Occupied'; // Red
        } elseif (strtolower($status) === 'exhumed') {
            $lotStatus = 'Burial On Process'; // Yellow
        }

        if ($lotStatus) {
            $updateLot = $conn->prepare("
                UPDATE lots
                SET status = ?
                WHERE area = ? AND block = ? AND rowNumber = ? AND lotNumber = ?
            ");
            $updateLot->bind_param("sssss", $lotStatus, $lot['area'], $lot['block'], $lot['rowNumber'], $lot['lotNumber']);
            $updateLot->execute();
        }
    }

    echo json_encode([
        "status" => "success",
        "message" => "Burial record updated and lot color adjusted successfully."
    ]);

} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
