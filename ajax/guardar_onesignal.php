<?php
session_start();
include("../includes/db.php");

if (!isset($_SESSION["user"])) {
    http_response_code(401);
    echo json_encode(['error' => 'Não autenticado']);
    exit();
}

$data = json_decode(file_get_contents('php://input'), true);
$user_id = $_SESSION["user"]["id"];
$onesignal_id = $data['user_id'] ?? null;

if (!$onesignal_id) {
    echo json_encode(['error' => 'No user ID']);
    exit();
}

// Adicionar coluna se não existir
$conn->query("ALTER TABLE bvf_alertas_utilizadores ADD COLUMN onesignal_id VARCHAR(255) NULL");

$stmt = $conn->prepare("UPDATE bvf_alertas_utilizadores SET onesignal_id = ? WHERE id = ?");
$stmt->bind_param("si", $onesignal_id, $user_id);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['error' => $stmt->error]);
}
$stmt->close();
?>