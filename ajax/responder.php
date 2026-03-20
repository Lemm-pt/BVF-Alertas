<?php
session_start();
include("../includes/db.php");

if (!isset($_SESSION["user"]["id"])) {
    http_response_code(401);
    die("Não autenticado");
}

$alerta_id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$tempo = isset($_POST['tempo']) ? (int)$_POST['tempo'] : null;
$obs = isset($_POST['obs']) ? trim($_POST['obs']) : '';
$user_id = (int)$_SESSION['user']['id'];

if ($alerta_id <= 0 || $tempo <= 0) {
    http_response_code(400);
    die("Dados inválidos (tempo e alerta são obrigatórios).");
}

// Impedir resposta duplicada
$check = $conn->query("SELECT id FROM bvf_alertas_respostas WHERE alerta_id = $alerta_id AND utilizador_id = $user_id");
if ($check->num_rows > 0) {
    die("Já respondeste a este alerta.");
}

$stmt = $conn->prepare("INSERT INTO bvf_alertas_respostas (alerta_id, utilizador_id, resposta, tempo_estimado, observacoes) VALUES (?, ?, 'disponivel', ?, ?)");
$stmt->bind_param("iiis", $alerta_id, $user_id, $tempo, $obs);

if ($stmt->execute()) {
    echo "Resposta registada com sucesso!";
} else {
    http_response_code(500);
    echo "Erro: " . $stmt->error;
}
$stmt->close();
$conn->close();
?>