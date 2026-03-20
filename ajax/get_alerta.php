<?php
session_start();
include("../includes/db.php");

if (!isset($_SESSION["user"])) {
    http_response_code(401);
    echo json_encode(['id' => null, 'html' => '']);
    exit();
}

$user_id = $_SESSION["user"]["id"];

$res = $conn->query("SELECT * FROM bvf_alertas_alertas ORDER BY id DESC LIMIT 1");

$response = ['id' => null, 'html' => ''];

if ($res->num_rows > 0) {
    $alerta = $res->fetch_assoc();
    $id = $alerta['id'];

    // Verificar se o utilizador já respondeu a este alerta
    $check = $conn->query("SELECT id FROM bvf_alertas_respostas WHERE alerta_id = $id AND utilizador_id = $user_id");
    if ($check->num_rows > 0) {
        $html = "<div style='padding:20px; background:#e6fffa; border-radius:8px;'>";
        $html .= "<i class='fas fa-check-circle' style='color:#38a169;'></i> Já respondeste a este alerta.</div>";
    } else {
        $html = "<h3 style='display:flex; gap:10px;'><i class='fas fa-bell' style='color:#e53e3e;'></i> 🚨 NOVO ALERTA</h3>";
        $html .= "<p><strong>Tipo:</strong> " . $alerta["tipo"] . "</p>";
        $html .= "<p><strong>Local:</strong> " . $alerta["localizacao"] . "</p>";
        $html .= "<p><strong>Viatura:</strong> " . ($alerta["viatura"] ?? '-') . "</p>";
        $html .= "<p><strong>Operacionais necessários:</strong> " . $alerta["operacionais_necessarios"] . "</p>";
        $html .= "<div class='campo-resposta'>";
        $html .= "<label>Tempo estimado (minutos):</label>";
        $html .= "<input type='number' id='tempo_{$id}' min='1' step='1' placeholder='Ex: 15'>";
        $html .= "</div>";
        $html .= "<div class='campo-resposta'>";
        $html .= "<label>Observações (opcional):</label>";
        $html .= "<textarea id='obs_{$id}' rows='2' placeholder='Ex: estou a 10 minutos...'></textarea>";
        $html .= "</div>";
        $html .= "<button class='btn-responder' onclick='responder({$id})'><i class='fas fa-thumbs-up'></i> Estou disponível</button>";
    }
    $response['id'] = $id;
    $response['html'] = $html;
}

header('Content-Type: application/json');
echo json_encode($response);
?>