<?php
session_start();
include("../includes/db.php");
include("../includes/onesignal_config.php");

if ($_SESSION["user"]["tipo"] != "admin") {
    http_response_code(403);
    echo json_encode(['error' => 'Acesso negado']);
    exit();
}

$alerta_id = $_POST['alerta_id'];
$tipo = $_POST['tipo'];
$local = $_POST['local'];

// Buscar todos os utilizadores com notificações ativas
$users = $conn->query("SELECT onesignal_id FROM bvf_alertas_utilizadores WHERE onesignal_id IS NOT NULL");

$player_ids = [];
while ($user = $users->fetch_assoc()) {
    $player_ids[] = $user['onesignal_id'];
}

if (empty($player_ids)) {
    echo json_encode(['success' => false, 'message' => 'Nenhum utilizador com notificações']);
    exit();
}

// Montar a notificação
$content = [
    "en" => "🚨 NOVO ALERTA #$alerta_id: $tipo em $local"
];

$headings = [
    "en" => "BVF Alertas"
];

$data = [
    "app_id" => ONESIGNAL_APP_ID,
    "include_player_ids" => $player_ids,
    "headings" => $headings,
    "contents" => $content,
    "url" => "https://bv-fao-alertas.lemm.pt/operacional.php",
    "data" => [
        "alerta_id" => $alerta_id,
        "tipo" => $tipo
    ],
    "small_icon" => "https://cdn-icons-png.flaticon.com/512/180/180305.png",
    "large_icon" => "https://cdn-icons-png.flaticon.com/512/180/180305.png",
    "chrome_web_icon" => "https://cdn-icons-png.flaticon.com/512/180/180305.png"
];

$fields = json_encode($data);

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "https://onesignal.com/api/v1/notifications");
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json; charset=utf-8',
    'Authorization: Basic ' . ONESIGNAL_API_KEY
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $fields);

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$result = json_decode($response, true);

if ($http_code == 200) {
    echo json_encode(['success' => true, 'response' => $result]);
} else {
    echo json_encode(['success' => false, 'error' => $result]);
}
?>